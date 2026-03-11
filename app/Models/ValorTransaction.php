<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ValorTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'req_txn_id',
        'epi',
        'amount',
        'valor_txn_id',
        'rrn',
        'auth_code',
        'valor_state',
        'valor_status',
        'valor_error_msg',
        'mx_transaction_id',
        'mx_payment_token',
        'mx_reference',
        'mx_batch',
        'card_type',
        'card_last4',
        'card_entry_mode',
        'masked_pan',
        'status',
        'transaction_type',
        'valor_response',
        'mx_response',
        'original_transaction_id',
        'voided_at',
        'refunded_at',
        'refund_amount',
        'refund_transaction_id',
        'merchant_id',
        'user_id',
        'pickup_job_id',
        'notes',
    ];

    protected $casts = [
        'amount'        => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'valor_response'=> 'array',
        'mx_response'   => 'array',
        'voided_at'     => 'datetime',
        'refunded_at'   => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    // ── Relationships ────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pickupJob()
    {
        return $this->belongsTo(PickupJob::class);
    }

    public function originalTransaction()
    {
        return $this->belongsTo(ValorTransaction::class, 'original_transaction_id');
    }

    public function voidTransactions()
    {
        return $this->hasMany(ValorTransaction::class, 'original_transaction_id')
            ->where('transaction_type', 'void');
    }

    public function refundTransactions()
    {
        return $this->hasMany(ValorTransaction::class, 'original_transaction_id')
            ->where('transaction_type', 'refund');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeSales($query)
    {
        return $query->where('transaction_type', 'sale');
    }

    public function scopeVoids($query)
    {
        return $query->where('transaction_type', 'void');
    }

    public function scopeRefunds($query)
    {
        return $query->where('transaction_type', 'refund');
    }

    public function scopeByDevice($query, $epi)
    {
        return $query->where('epi', $epi);
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    // ── Helper Methods ───────────────────────────────────────────────────────

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isVoided(): bool
    {
        return $this->status === 'voided';
    }

    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }

    public function canBeVoided(): bool
    {
        return $this->isApproved()
            && !$this->isVoided()
            && !$this->isRefunded()
            && $this->transaction_type === 'sale';
    }

    public function canBeRefunded(): bool
    {
        return $this->isApproved()
            && !$this->isVoided()
            && !$this->isRefunded()
            && $this->transaction_type === 'sale';
    }

    public function getDisplayAmount(): string
    {
        return '$' . number_format((float) $this->amount, 2);
    }

    public function getFormattedCardNumber(): string
    {
        return $this->masked_pan ?: (($this->card_type ?? '') . ' ****' . $this->card_last4);
    }

    public function getRefundableAmount(): float
    {
        return (float) $this->amount;
    }
}
