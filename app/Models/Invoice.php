<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'vehicle_id',
        'subtotal',
        'tax',
        'discount',
        'total',
        'paid',
        'payment_method',
        'payment_status',
        'notes',
        'invoice_date',
        'due_date',
        'paid_date'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid' => 'decimal:2',
        'invoice_date' => 'date',
        'due_date' => 'date',
        'paid_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Relationships
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    /**
     * Scopes
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeUnpaid($query)
    {
        return $query->where('payment_status', 'unpaid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('payment_status', 'unpaid')
                    ->where('due_date', '<', now());
    }

    /**
     * Accessors
     */
    public function getBalanceAttribute()
    {
        return $this->total - $this->paid;
    }

    public function getIsOverdueAttribute()
    {
        return $this->payment_status === 'unpaid' && 
               $this->due_date && 
               $this->due_date->isPast();
    }

    /**
     * Helper Methods
     */
    public function markAsPaid($amount = null, $paymentMethod = 'cash')
    {
        $this->paid = $amount ?? $this->total;
        $this->payment_method = $paymentMethod;
        $this->payment_status = $this->paid >= $this->total ? 'paid' : 'partial';
        $this->paid_date = now();
        $this->save();
    }

    public function calculateTotals()
    {
        $subtotal = $this->items()->sum('total');
        $this->subtotal = $subtotal;
        $this->tax = round($subtotal * 0.0925, 2); // 9.25% tax for Memphis, TN
        $this->total = $this->subtotal + $this->tax - $this->discount;
        $this->save();
    }

    public static function generateInvoiceNumber()
    {
        return \App\Library\AutoMechanicsLibrary::generateInvoiceNumber('INV');
    }
}
