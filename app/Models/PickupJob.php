<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PickupJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_address',
        'vehicle_year',
        'vehicle_make',
        'vehicle_model',
        'vehicle_color',
        'vehicle_vin',
        'vehicle_license_plate',
        'vehicle_mileage',
        'vehicle_drivable',
        'rims_on_vehicle',
        'rim_count',
        'rim_size',
        'rim_bolt_pattern',
        'rim_offset',
        'rim_material',
        'rim_description',
        'rim_condition',
        'rim_damage_notes',
        'service_type',
        'status',
        'assigned_driver_id',
        'scheduled_pickup',
        'actual_pickup_at',
        'in_shop_at',
        'expected_completion_at',
        'admin_notes',
        'driver_notes',
        'photos',
        'wheel_details',
        'service_request_id',
        'tracking_token',
        'referral_source_id',
        'approval_status',
        // Pricing
        'line_items',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount_amount',
        'total_amount',
        // Payment
        'payment_status',
        'payment_method',
        'amount_paid',
        'payment_notes',
        'valor_transaction_id',
        // Signatures
        'pickup_signature',
        'dropoff_signature',
    ];

    protected $casts = [
        'scheduled_pickup'      => 'datetime',
        'actual_pickup_at'      => 'datetime',
        'in_shop_at'            => 'datetime',
        'expected_completion_at'=> 'datetime',
        'photos'          => 'array',
        'wheel_details'   => 'array',
        'line_items'      => 'array',
        'subtotal'        => 'decimal:2',
        'tax_rate'        => 'decimal:2',
        'tax_amount'      => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount'    => 'decimal:2',
        'amount_paid'     => 'decimal:2',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function assignedDriver()
    {
        return $this->belongsTo(User::class, 'assigned_driver_id');
    }

    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function referralSource()
    {
        return $this->belongsTo(ReferralSource::class);
    }

    public function commission()
    {
        return $this->hasOne(ReferralCommission::class);
    }

    public function valorTransaction()
    {
        return $this->belongsTo(ValorTransaction::class);
    }

    // ── Helpers ────────────────────────────────────────────────

    public function getVehicleDescriptionAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->vehicle_year,
            $this->vehicle_make,
            $this->vehicle_model,
        ]))) ?: 'Vehicle not specified';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'   => 'Pending Dispatch',
            'dispatched'=> 'Dispatched',
            'en_route'  => 'En Route',
            'picked_up' => 'Picked Up',
            'in_shop'   => 'In Shop',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default     => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'secondary',
            'dispatched' => 'warning',
            'en_route'   => 'info',
            'picked_up'  => 'primary',
            'in_shop'    => 'success',
            'completed'  => 'dark',
            'cancelled'  => 'light',
            default      => 'secondary',
        };
    }

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function scopeForDriver($query, int $userId)
    {
        return $query->where('assigned_driver_id', $userId);
    }
}
