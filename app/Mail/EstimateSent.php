<?php

namespace App\Mail;

use App\Models\MaintenanceRecord;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EstimateSent extends Mailable
{
    use Queueable, SerializesModels;

    public $workOrder;
    public $approvalUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(MaintenanceRecord $workOrder)
    {
        $this->workOrder = $workOrder;
        $this->approvalUrl = route('estimate.show', $workOrder->approval_token);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Service Estimate for Your ' . $this->workOrder->vehicle->year . ' ' . $this->workOrder->vehicle->make . ' ' . $this->workOrder->vehicle->model,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.estimate-sent',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
