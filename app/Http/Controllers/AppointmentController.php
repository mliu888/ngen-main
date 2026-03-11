<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Vehicle, Appointment};
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['customer', 'vehicle']);

        // Filter by date
        $date = $request->get('date', now()->format('Y-m-d'));
        $query->whereDate('appointment_date', $date);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('appointment_time')->paginate(20);

        // Get available time slots
        $existingTimes = $query->pluck('appointment_time')->toArray();
        $availableSlots = \App\Library\AutoMechanicsLibrary::getAvailableTimeSlots(
            $date,
            $existingTimes
        );

        return view('appointments.index', compact('appointments', 'availableSlots', 'date'));
    }

    public function calendar(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $startDate = Carbon::create($year, $month, 1);
        $endDate = $startDate->copy()->endOfMonth();

        $appointments = Appointment::whereBetween('appointment_date', [$startDate, $endDate])
            ->with(['customer', 'vehicle'])
            ->get()
            ->groupBy(function($appointment) {
                return $appointment->appointment_date->format('Y-m-d');
            });

        return view('appointments.calendar', compact('appointments', 'month', 'year', 'startDate', 'endDate'));
    }

    public function create(Request $request)
    {
        $customerId = $request->get('customer_id');
        $vehicleId = $request->get('vehicle_id');
        $date = $request->get('date', now()->format('Y-m-d'));

        $customer = $customerId ? Customer::find($customerId) : null;
        $vehicle = $vehicleId ? Vehicle::find($vehicleId) : null;
        $customers = Customer::orderBy('last_name')->orderBy('first_name')->get();
        $vehicles = Vehicle::with('customer')->orderBy('year', 'desc')->get();

        // Get available time slots
        $existingTimes = Appointment::whereDate('appointment_date', $date)
            ->pluck('appointment_time')
            ->toArray();

        $availableSlots = \App\Library\AutoMechanicsLibrary::getAvailableTimeSlots(
            $date,
            $existingTimes
        );

        return view('appointments.create', compact('customer', 'vehicle', 'date', 'availableSlots', 'customers', 'vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'service_type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'estimated_duration' => 'required|integer|min:30',
            'notes' => 'nullable|string'
        ]);

        // Validate that the vehicle belongs to the selected customer
        $vehicle = Vehicle::find($validated['vehicle_id']);
        if ($vehicle->customer_id !== (int)$validated['customer_id']) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['vehicle_id' => 'The selected vehicle does not belong to the selected customer.']);
        }

        $validated['status'] = 'scheduled';

        $appointment = Appointment::create($validated);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Appointment scheduled successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['customer', 'vehicle']);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $appointment->load(['customer', 'vehicle']);

        return view('appointments.edit', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'service_type' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:scheduled,confirmed,in_progress,completed,cancelled',
            'technician' => 'nullable|string|max:255',
            'estimated_duration' => 'required|integer|min:30',
            'notes' => 'nullable|string'
        ]);

        $appointment->update($validated);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|in:scheduled,confirmed,in_progress,completed,cancelled'
        ]);

        $appointment->update($validated);

        return redirect()->back()
            ->with('success', 'Appointment status updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment cancelled.');
    }

    public function checkAvailability(Request $request)
    {
        $date = $request->get('date');
        $time = $request->get('time');

        $exists = Appointment::whereDate('appointment_date', $date)
            ->where('appointment_time', $time)
            ->where('status', '!=', 'cancelled')
            ->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Time slot is already booked' : 'Time slot is available'
        ]);
    }

    public function sendReminder(Appointment $appointment)
    {
        // This would integrate with an SMS/Email service
        // For now, we'll just mark it as sent

        return redirect()->back()
            ->with('success', 'Reminder sent to ' . $appointment->customer->full_name);
    }
}
