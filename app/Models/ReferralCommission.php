<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralCommission extends Model
{
    protected $fillable = [
        'referral_source_id',
        'pickup_job_id',
        'job_revenue',
        'amount',
        'status',
        'approved_at',
        'paid_at',
        'paid_by',
        'notes',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'paid_at'     => 'datetime',
        'job_revenue' => 'decimal:2',
        'amount'      => 'decimal:2',
    ];

    public function referralSource()
    {
        return $this->belongsTo(ReferralSource::class);
    }

    public function pickupJob()
    {
        return $this->belongsTo(PickupJob::class);
    }

    public function paidByUser()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }
}
