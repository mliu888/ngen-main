<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'customer_id',
        'name',
        'email',
        'phone',
        'vehicle_year',
        'vehicle_make',
        'vehicle_model',
        'service_type',
        'preferred_date',
        'message',
        'description',
        'customer_notes',
        'status',
        'admin_notes',
        'source',
        'checked_in_at',
        'checked_in_by',
        'assigned_technician_id',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'checked_in_at' => 'datetime',
    ];

    // Relationships
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function assignedTechnician()
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }
}
