<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReferralSource extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_name',
        'email',
        'phone',
        'company_address',
        'company_website',
        'logo_path',
        'slug',
        'notes',
        'is_active',
        'requires_approval',
        'notify_on_updates',
        'commission_type',
        'commission_rate',
        'commission_notes',
    ];

    protected $casts = [
        'is_active'         => 'boolean',
        'requires_approval' => 'boolean',
        'notify_on_updates' => 'boolean',
        'commission_rate'   => 'decimal:2',
    ];

    // ── Relationships ──────────────────────────────────────────

    public function pickupJobs()
    {
        return $this->hasMany(PickupJob::class);
    }

    public function commissions()
    {
        return $this->hasMany(ReferralCommission::class);
    }

    // ── Accessors ──────────────────────────────────────────────

    public function getReferralUrlAttribute(): string
    {
        return url('/refer/' . $this->slug);
    }

    // ── Helpers ────────────────────────────────────────────────

    /**
     * Calculate the commission amount for a given job revenue.
     */
    public function calculateCommission(float $revenue): float
    {
        if ($this->commission_type === 'percentage') {
            return round($revenue * ($this->commission_rate / 100), 2);
        }
        if ($this->commission_type === 'flat') {
            return (float) $this->commission_rate;
        }
        return 0.0;
    }

    public function getCommissionLabelAttribute(): string
    {
        return match ($this->commission_type) {
            'percentage' => $this->commission_rate . '% of job total',
            'flat'       => '$' . number_format($this->commission_rate, 2) . ' per completed job',
            default      => 'No commission',
        };
    }
}
