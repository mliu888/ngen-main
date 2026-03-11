<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\AppointmentResource;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Get appointments for current user
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user instanceof \App\Models\Customer) {
            $appointments = $user->appointments()
                ->with(['vehicle'])
                ->orderBy('appointment_date', 'desc')
                ->paginate(20);
        } else {
            $query = Appointment::with(['customer', 'vehicle']);

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('date')) {
                $query->whereDate('appointment_date', $request->date);
            }

            $appointments = $query->orderBy('appointment_date', 'asc')
                ->orderBy('appointment_time', 'asc')
                ->paginate(20);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'appointments' => AppointmentResource::collection($appointments),
            ],
        ]);
    }

    /**
     * Create new appointment
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'service_type' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $data = $request->only([
            'vehicle_id',
            'appointment_date',
            'appointment_time',
            'service_type',
            'description',
        ]);

        if ($user instanceof \App\Models\Customer) {
            $data['customer_id'] = $user->id;
            $data['status'] = 'scheduled';
        } else {
            $data['customer_id'] = $request->customer_id;
            $data['status'] = $request->status ?? 'scheduled';
            $data['technician'] = $request->technician;
        }

        $appointment = Appointment::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Appointment created successfully',
            'data' => [
                'appointment' => new AppointmentResource($appointment->load(['customer', 'vehicle'])),
            ],
        ], 201);
    }

    /**
     * Get specific appointment
     */
    public function show($id)
    {
        $appointment = Appointment::with(['customer', 'vehicle'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'appointment' => new AppointmentResource($appointment),
            ],
        ]);
    }

    /**
     * Update appointment
     */
    public function update(Request $request, $id)
    {
        $appointment = Appointment::findOrFail($id);

        $request->validate([
            'appointment_date' => 'sometimes|date',
            'appointment_time' => 'sometimes|date_format:H:i',
            'service_type' => 'sometimes|string',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:scheduled,confirmed,in_progress,completed,cancelled',
        ]);

        $appointment->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Appointment updated successfully',
            'data' => [
                'appointment' => new AppointmentResource($appointment->fresh(['customer', 'vehicle'])),
            ],
        ]);
    }

    /**
     * Cancel appointment
     */
    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Appointment cancelled successfully',
        ]);
    }

    /**
     * Get available time slots
     */
    public function availableSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        $slots = \App\Library\AutoMechanicsLibrary::getAvailableTimeSlots($request->date);

        return response()->json([
            'success' => true,
            'data' => [
                'available_slots' => $slots,
            ],
        ]);
    }
}
