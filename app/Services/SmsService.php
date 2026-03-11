<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $accountSid;
    protected $authToken;
    protected $fromNumber;
    protected $enabled;

    public function __construct()
    {
        $this->accountSid = env('TWILIO_ACCOUNT_SID');
        $this->authToken = env('TWILIO_AUTH_TOKEN');
        $this->fromNumber = env('TWILIO_FROM_NUMBER');
        $this->enabled = env('SMS_ENABLED', false);
    }

    /**
     * Send SMS using Twilio API
     *
     * @param string $to Phone number to send to
     * @param string $message Message content
     * @return bool Success status
     */
    public function send(string $to, string $message): bool
    {
        // Check if SMS is enabled
        if (!$this->enabled) {
            Log::info('SMS sending is disabled. Would have sent to: ' . $to);
            return true; // Return true to not block the flow
        }

        // Validate configuration
        if (!$this->accountSid || !$this->authToken || !$this->fromNumber) {
            Log::error('Twilio credentials not configured');
            return false;
        }

        try {
            // Format phone number (ensure it has country code)
            $to = $this->formatPhoneNumber($to);

            // Send via Twilio API
            $response = Http::withBasicAuth($this->accountSid, $this->authToken)
                ->asForm()
                ->post("https://api.twilio.com/2010-04-01/Accounts/{$this->accountSid}/Messages.json", [
                    'From' => $this->fromNumber,
                    'To' => $to,
                    'Body' => $message,
                ]);

            if ($response->successful()) {
                Log::info('SMS sent successfully to: ' . $to);
                return true;
            } else {
                Log::error('Failed to send SMS: ' . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error('SMS sending exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Format phone number to E.164 format
     *
     * @param string $phone Phone number
     * @return string Formatted phone number
     */
    protected function formatPhoneNumber(string $phone): string
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // If it doesn't start with country code, assume US (+1)
        if (strlen($phone) == 10) {
            $phone = '1' . $phone;
        }

        // Add + prefix if not present
        if (!str_starts_with($phone, '+')) {
            $phone = '+' . $phone;
        }

        return $phone;
    }

    /**
     * Send appointment reminder SMS
     *
     * @param \App\Models\Appointment $appointment
     * @return bool
     */
    public function sendAppointmentReminder($appointment): bool
    {
        $customerName = $appointment->customer->first_name;
        $date = $appointment->appointment_date->format('l, M j');
        $time = \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A');
        $service = $appointment->service_type;

        $message = "Hi {$customerName}! Reminder: Your {$service} appointment at Russell Tire is scheduled for {$date} at {$time}. Need to reschedule? Call 901-357-2348";

        return $this->send($appointment->customer->phone, $message);
    }
}
