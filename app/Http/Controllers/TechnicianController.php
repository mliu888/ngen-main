<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = User::whereIn('role', ['technician', 'manager', 'admin', 'service_advisor'])
            ->orderBy('name')
            ->paginate(20);

        return view('technicians.index', compact('technicians'));
    }

    public function create()
    {
        return view('technicians.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,manager,technician,service_advisor',
            'phone' => 'nullable|string|max:20',
            'hourly_rate' => 'nullable|numeric|min:0|max:999.99',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->has('is_active');

        $technician = User::create($validated);

        return redirect()->route('technicians.show', $technician)
            ->with('success', 'Technician created successfully.');
    }

    public function show(User $technician)
    {
        $technician->load(['assignedWorkOrders', 'timeClockEntries' => function ($query) {
            $query->latest()->limit(20);
        }]);

        $stats = [
            'total_work_orders' => $technician->assignedWorkOrders()->count(),
            'active_work_orders' => $technician->assignedWorkOrders()->whereIn('status', ['pending', 'in_progress'])->count(),
            'completed_today' => $technician->assignedWorkOrders()->where('completed_at', '>=', now()->startOfDay())->count(),
            'hours_this_week' => round($technician->timeClockEntries()->where('clock_in', '>=', now()->startOfWeek())->sum('total_minutes') / 60, 2),
            'earnings_this_week' => $technician->timeClockEntries()->where('clock_in', '>=', now()->startOfWeek())->sum('pay_amount'),
        ];

        return view('technicians.show', compact('technician', 'stats'));
    }

    public function edit(User $technician)
    {
        return view('technicians.edit', compact('technician'));
    }

    public function update(Request $request, User $technician)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $technician->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,manager,technician,service_advisor',
            'phone' => 'nullable|string|max:20',
            'hourly_rate' => 'nullable|numeric|min:0|max:999.99',
            'is_active' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->has('is_active');

        $technician->update($validated);

        return redirect()->route('technicians.show', $technician)
            ->with('success', 'Technician updated successfully.');
    }

    public function destroy(User $technician)
    {
        $technician->delete();

        return redirect()->route('technicians.index')
            ->with('success', 'Technician deleted successfully.');
    }
}
