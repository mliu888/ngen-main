<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Appointment;
use App\Library\AutoMechanicsLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerPortalController extends Controller
{
    /**
     * Customer Portal Dashboard
     */
    public function dashboard()
    {
        $customer = Auth::guard('customer')->user();

        // Get customer's vehicles
        $vehicles = $customer->vehicles()->get();

        // Get upcoming appointments
        $upcomingAppointments = $customer->appointments()
            ->where('appointment_date', '>=', now())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        // Get recent invoices
        $recentInvoices = $customer->invoices()
            ->latest('invoice_date')
            ->limit(5)
            ->get();

        // Get unpaid invoices
        $unpaidInvoices = $customer->invoices()
            ->where('payment_status', '!=', 'paid')
            ->get();

        // Calculate stats
        $totalSpent = $customer->getTotalSpent();
        $visitCount = $customer->getVisitCount();

        return view('portal.dashboard', compact(
            'customer',
            'vehicles',
            'upcomingAppointments',
            'recentInvoices',
            'unpaidInvoices',
            'totalSpent',
            'visitCount'
        ));
    }

    /**
     * Service History
     */
    public function serviceHistory()
    {
        $customer = Auth::guard('customer')->user();

        $invoices = $customer->invoices()
            ->with(['vehicle', 'items', 'services'])
            ->latest('invoice_date')
            ->paginate(10);

        return view('portal.service-history', compact('customer', 'invoices'));
    }

    /**
     * View Invoices
     */
    public function invoices()
    {
        $customer = Auth::guard('customer')->user();

        $invoices = $customer->invoices()
            ->with('vehicle')
            ->latest('invoice_date')
            ->paginate(15);

        return view('portal.invoices', compact('customer', 'invoices'));
    }

    /**
     * View Single Invoice
     */
    public function showInvoice($id)
    {
        $customer = Auth::guard('customer')->user();

        $invoice = $customer->invoices()
            ->with(['vehicle', 'items'])
            ->findOrFail($id);

        return view('portal.invoice-detail', compact('customer', 'invoice'));
    }

    /**
     * Download Invoice PDF
     */
    public function downloadInvoice($id)
    {
        $customer = Auth::guard('customer')->user();

        $invoice = $customer->invoices()
            ->with(['vehicle', 'items'])
            ->findOrFail($id);

        // For now, redirect to print view
        // In production, you would generate a PDF here
        return view('invoices.print', compact('invoice'));
    }

    /**
     * Book Appointment Form
     */
    public function bookAppointment()
    {
        $customer = Auth::guard('customer')->user();
        $vehicles = $customer->vehicles;

        // Get available dates (next 30 days, weekdays only)
        $availableDates = [];
        for ($i = 1; $i <= 30; $i++) {
            $date = now()->addDays($i);
            if ($date->isWeekday()) {
                $availableDates[] = $date->format('Y-m-d');
            }
        }

        return view('portal.book-appointment', compact('customer', 'vehicles', 'availableDates'));
    }

    /**
     * Get available time slots for a date
     */
    public function getAvailableSlots(Request $request)
    {
        $date = $request->get('date');

        $existingAppointments = Appointment::whereDate('appointment_date', $date)
            ->pluck('appointment_time')
            ->toArray();

        $availableSlots = AutoMechanicsLibrary::getAvailableTimeSlots($date, $existingAppointments);

        return response()->json($availableSlots);
    }

    /**
     * Store New Appointment
     */
    public function storeAppointment(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required',
            'service_type' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Verify the vehicle belongs to the customer
        $vehicle = $customer->vehicles()->findOrFail($validated['vehicle_id']);

        $appointment = Appointment::create([
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'service_type' => $validated['service_type'],
            'description' => $validated['description'],
            'status' => 'scheduled',
            'estimated_duration' => 60,
        ]);

        return redirect()->route('portal.dashboard')
            ->with('success', 'Appointment scheduled successfully! We will contact you to confirm.');
    }

    /**
     * My Vehicles
     */
    public function vehicles()
    {
        $customer = Auth::guard('customer')->user();
        $vehicles = $customer->vehicles()->with('appointments', 'maintenanceRecords')->get();

        return view('portal.vehicles', compact('customer', 'vehicles'));
    }

    /**
     * Profile Settings
     */
    public function profile()
    {
        $customer = Auth::guard('customer')->user();

        return view('portal.profile', compact('customer'));
    }

    /**
     * Update Profile
     */
    public function updateProfile(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:2',
            'zip_code' => 'nullable|string|max:10',
            'preferred_contact_method' => 'required|in:phone,email,mobile',
            'marketing_consent' => 'boolean',
        ]);

        $customer->update($validated);

        return redirect()->route('portal.profile')
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Change Password
     */
    public function changePassword(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $customer->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $customer->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('portal.profile')
            ->with('success', 'Password changed successfully.');
    }
}
