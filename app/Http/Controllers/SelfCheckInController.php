<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use App\Mail\ServiceRequestReceived;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SelfCheckInController extends Controller
{
    /**
     * Show the mobile-friendly self check-in form (kiosk / walk-in)
     */
    public function show()
    {
        return view('self-checkin.index');
    }

    /**
     * Process the self check-in submission
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'nullable|email|max:255',
            'vehicle_year'  => 'nullable|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'vehicle_make'  => 'nullable|string|max:100',
            'vehicle_model' => 'nullable|string|max:100',
            'service_type'  => 'required|string|max:500',
            'customer_notes'=> 'nullable|string|max:1000',
        ]);

        $serviceRequest = ServiceRequest::create([
            'name'           => $validated['name'],
            'phone'          => $validated['phone'],
            'email'          => $validated['email'] ?? null,
            'vehicle_year'   => $validated['vehicle_year'] ?? null,
            'vehicle_make'   => $validated['vehicle_make'] ?? null,
            'vehicle_model'  => $validated['vehicle_model'] ?? null,
            'service_type'   => $validated['service_type'],
            'customer_notes' => $validated['customer_notes'] ?? null,
            'status'         => 'queued',
            'source'         => 'self_checkin',
            'checked_in_at'  => now(),
        ]);

        // Notify staff
        $notificationEmail = env('SERVICE_REQUEST_EMAIL', env('MAIL_FROM_ADDRESS', 'admin@example.com'));
        try {
            Mail::to($notificationEmail)->send(new ServiceRequestReceived($serviceRequest));
        } catch (\Exception $e) {
            Log::error('Self check-in notification failed: ' . $e->getMessage());
        }

        return redirect()->route('self-checkin.confirmation', ['id' => $serviceRequest->id]);
    }

    /**
     * Show confirmation screen after check-in
     */
    public function confirmation(Request $request)
    {
        $serviceRequest = ServiceRequest::findOrFail($request->query('id'));
        return view('self-checkin.confirmation', compact('serviceRequest'));
    }
}
