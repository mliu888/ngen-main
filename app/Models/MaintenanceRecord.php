<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'service_date',
        'mileage',
        'service_type',
        'status',
        'description',
        'cost',
        'next_service_date',
        'next_service_mileage',
        'technician',
        'assigned_technician_id',
        'started_at',
        'completed_at',
        'notes',
        'photos',
        'estimate_sent_at',
        'estimate_approved_at',
        'estimate_approved_by',
        'estimate_notes',
        'approval_token',
        'invoice_id',
    ];

    protected $casts = [
        'service_date' => 'date',
        'next_service_date' => 'date',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'estimate_sent_at' => 'datetime',
        'estimate_approved_at' => 'datetime',
        'mileage' => 'integer',
        'next_service_mileage' => 'integer',
        'cost' => 'decimal:2'
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function assignedTechnician()
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }

    public function timeClockEntries()
    {
        return $this->hasMany(TimeClockEntry::class);
    }

    public function items()
    {
        return $this->hasMany(WorkOrderItem::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function getTotalLaborHoursAttribute()
    {
        return round($this->timeClockEntries()->sum('total_minutes') / 60, 2);
    }

    public function getTotalLaborCostAttribute()
    {
        return $this->timeClockEntries()->sum('pay_amount');
    }

    /**
     * Calculate estimate total from all line items
     */
    public function getEstimateTotalAttribute()
    {
        return $this->items()->sum('total');
    }

    /**
     * Generate a unique approval token for customer estimate approval
     */
    public function generateApprovalToken()
    {
        $this->approval_token = bin2hex(random_bytes(32));
        $this->save();
        return $this->approval_token;
    }

    /**
     * Check if estimate has been sent
     */
    public function isEstimateSent()
    {
        return !is_null($this->estimate_sent_at);
    }

    /**
     * Check if estimate has been approved
     */
    public function isEstimateApproved()
    {
        return !is_null($this->estimate_approved_at);
    }

    /**
     * Check if this is in estimate mode (draft or estimate status)
     */
    public function isEstimateMode()
    {
        return in_array($this->status, ['draft', 'estimate', 'pending_approval']);
    }

    /**
     * Convert work order to invoice
     */
    public function convertToInvoice()
    {
        $invoice = Invoice::create([
            'customer_id' => $this->vehicle->customer_id,
            'vehicle_id' => $this->vehicle_id,
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'invoice_date' => now(),
            'due_date' => now()->addDays(30),
            'notes' => "Converted from Work Order #{$this->id} - {$this->service_type}",
            'subtotal' => 0,
            'tax' => 0,
            'total' => 0,
        ]);

        // Copy all line items from work order to invoice
        foreach ($this->items as $item) {
            $invoice->items()->create([
                'item_type' => $item->type,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total' => $item->total,
            ]);
        }

        // Recalculate invoice totals
        $invoice->calculateTotals();

        // Link work order to invoice and update status
        $this->invoice_id = $invoice->id;
        $this->status = 'invoiced';
        $this->save();

        return $invoice;
    }
}
