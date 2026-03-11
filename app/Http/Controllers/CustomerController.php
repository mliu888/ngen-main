<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Library\CustomerManager;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by customer level
        if ($request->has('level') && $request->level !== 'all') {
            $query->where('customer_level', $request->level);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'last_name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $customers = $query->paginate(20);

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created customer
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email',
            'phone' => 'required|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:2',
            'zip_code' => 'nullable|string|max:10',
            'customer_type' => 'required|in:individual,business',
            'customer_level' => 'required|in:regular,preferred,vip,commercial'
        ]);

        $customer = Customer::create($validated);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified customer
     */
    public function show(Customer $customer)
    {
        $customer->load(['vehicles', 'invoices' => function($query) {
            $query->latest()->limit(10);
        }, 'appointments' => function($query) {
            $query->where('appointment_date', '>=', now())->orderBy('appointment_date');
        }]);

        // Calculate customer metrics
        $totalSpent = $customer->getTotalSpent();
        $visitCount = $customer->getVisitCount();
        $lastVisit = $customer->getLastVisitDate();

        // Calculate lifetime value
        $avgMonthsBetweenVisits = 3; // This should be calculated from actual data
        $lifetimeValue = CustomerManager::calculateCustomerLifetimeValue(
            $totalSpent,
            $visitCount,
            $avgMonthsBetweenVisits
        );

        return view('customers.show', compact('customer', 'totalSpent', 'visitCount', 'lastVisit', 'lifetimeValue'));
    }

    /**
     * Show the form for editing the specified customer
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:2',
            'zip_code' => 'nullable|string|max:10',
            'customer_type' => 'required|in:individual,business',
            'customer_level' => 'required|in:regular,preferred,vip,commercial'
        ]);

        $customer->update($validated);

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified customer
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }

    /**
     * Get customer reminders
     */
    public function reminders(Customer $customer)
    {
        $reminders = [];

        foreach ($customer->vehicles as $vehicle) {
            if ($vehicle->last_service_date && $vehicle->last_service_type) {
                $vehicleReminders = CustomerManager::generateCustomerReminders(
                    $vehicle->last_service_date->format('Y-m-d'),
                    $vehicle->last_service_type,
                    $vehicle->mileage
                );

                if (!empty($vehicleReminders)) {
                    $reminders[$vehicle->id] = [
                        'vehicle' => $vehicle->full_description,
                        'reminders' => $vehicleReminders
                    ];
                }
            }
        }

        return response()->json($reminders);
    }

    /**
     * Search customers (for AJAX)
     */
    public function search(Request $request)
    {
        $term = $request->get('term', '');

        $customers = Customer::where('first_name', 'like', "%{$term}%")
            ->orWhere('last_name', 'like', "%{$term}%")
            ->orWhere('phone', 'like', "%{$term}%")
            ->orWhere('email', 'like', "%{$term}%")
            ->limit(10)
            ->get()
            ->map(function($customer) {
                return [
                    'id' => $customer->id,
                    'text' => $customer->full_name . ' - ' . $customer->phone
                ];
            });

        return response()->json($customers);
    }
}
