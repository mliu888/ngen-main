<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'vehicle_id',
        'service_type',
        'description',
        'labor_hours',
        'labor_rate',
        'labor_cost',
        'parts_cost',
        'total_cost',
        'technician',
        'status',
        'completed_at'
    ];

    protected $casts = [
        'labor_hours' => 'decimal:2',
        'labor_rate' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'parts_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'completed_at' => 'datetime'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
