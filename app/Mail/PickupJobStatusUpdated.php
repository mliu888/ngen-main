<?php

namespace App\Mail;

use App\Models\PickupJob;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PickupJobStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PickupJob $job,
        public string    $previousStatus
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Wheel Pickup Update — ' . $this->job->customer_name . ' (' . $this->job->status_label . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pickup-job-status-updated',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
