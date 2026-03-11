<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use App\Mail\AppointmentReminder;
use App\Services\SmsService;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendAppointmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appointments:send-reminders {--hours=24 : Hours before appointment to send reminder}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send appointment reminders via email and SMS';

    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        parent::__construct();
        $this->smsService = $smsService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $hoursAhead = $this->option('hours');
        $reminderTime = Carbon::now()->addHours($hoursAhead);

        $this->info("Looking for appointments around " . $reminderTime->format('Y-m-d H:i'));

        // Find appointments that need reminders
        // Appointments that are:
        // 1. Scheduled or confirmed status
        // 2. Happening within the next X hours (with 1 hour buffer)
        // 3. Haven't had reminder sent yet
        // 4. Have reminders enabled
        $appointments = Appointment::with(['customer', 'vehicle'])
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->where('reminder_enabled', true)
            ->whereNull('reminder_sent_at')
            ->whereDate('appointment_date', $reminderTime->format('Y-m-d'))
            ->whereBetween('appointment_time', [
                $reminderTime->subHour()->format('H:i:s'),
                $reminderTime->addHours(2)->format('H:i:s')
            ])
            ->get();

        if ($appointments->isEmpty()) {
            $this->info('No appointments found that need reminders.');
            return 0;
        }

        $this->info('Found ' . $appointments->count() . ' appointment(s) to send reminders for.');

        $emailCount = 0;
        $smsCount = 0;

        foreach ($appointments as $appointment) {
            $this->line("Processing appointment #{$appointment->id} for {$appointment->customer->full_name}");

            // Send email reminder
            try {
                Mail::to($appointment->customer->email)->send(new AppointmentReminder($appointment));
                $appointment->email_reminder_sent_at = now();
                $emailCount++;
                $this->info("  ✓ Email sent to {$appointment->customer->email}");
            } catch (\Exception $e) {
                $this->error("  ✗ Failed to send email: " . $e->getMessage());
            }

            // Send SMS reminder if phone number exists
            if ($appointment->customer->phone) {
                try {
                    $sent = $this->smsService->sendAppointmentReminder($appointment);
                    if ($sent) {
                        $appointment->sms_reminder_sent_at = now();
                        $smsCount++;
                        $this->info("  ✓ SMS sent to {$appointment->customer->phone}");
                    } else {
                        $this->warn("  ⚠ SMS sending failed for {$appointment->customer->phone}");
                    }
                } catch (\Exception $e) {
                    $this->error("  ✗ Failed to send SMS: " . $e->getMessage());
                }
            }

            // Mark reminder as sent
            $appointment->reminder_sent_at = now();
            $appointment->save();
        }

        $this->newLine();
        $this->info("✓ Reminders sent successfully!");
        $this->info("  - Email reminders: {$emailCount}");
        $this->info("  - SMS reminders: {$smsCount}");

        return 0;
    }
}
