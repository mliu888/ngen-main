<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'mobile',
        'address',
        'city',
        'state',
        'zip_code',
        'customer_type',
        'customer_level',
        'notes',
        'preferred_contact_method',
        'marketing_consent',
        'password'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'marketing_consent' => 'boolean',
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Relationships
     */
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Accessors & Mutators
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function scopeVip($query)
    {
        return $query->where('customer_level', 'vip');
    }

    public function scopePreferred($query)
    {
        return $query->where('customer_level', 'preferred');
    }

    /**
     * Helper Methods
     */
    public function getTotalSpent()
    {
        return $this->invoices()->sum('total');
    }

    public function getVisitCount()
    {
        return $this->invoices()->count();
    }

    public function getLastVisitDate()
    {
        $lastInvoice = $this->invoices()->latest()->first();
        return $lastInvoice ? $lastInvoice->created_at : null;
    }
}
