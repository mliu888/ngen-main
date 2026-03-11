<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'vin',
        'year',
        'make',
        'model',
        'trim',
        'color',
        'license_plate',
        'mileage',
        'tire_size_front',
        'tire_size_rear',
        'notes',
        'last_service_date',
        'last_service_type'
    ];

    protected $casts = [
        'year' => 'integer',
        'mileage' => 'integer',
        'last_service_date' => 'date',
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

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function maintenanceRecords()
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function photos()
    {
        return $this->hasMany(VehiclePhoto::class);
    }

    /**
     * Accessors
     */
    public function getFullDescriptionAttribute()
    {
        return "{$this->year} {$this->make} {$this->model}";
    }

    /**
     * Scopes
     */
    public function scopeByCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeNeedsMaintenance($query)
    {
        // Vehicles that haven't been serviced in 90 days
        return $query->where('last_service_date', '<', now()->subDays(90));
    }

    /**
     * Helper Methods
     */
    public function updateMileage($newMileage)
    {
        if ($newMileage > $this->mileage) {
            $this->mileage = $newMileage;
            $this->save();
        }
    }

    public function getMaintenanceSchedule()
    {
        return \App\Library\AutoMechanicsLibrary::getMaintenanceSchedule($this->mileage);
    }

    public function decodeVIN()
    {
        return \App\Library\AutoMechanicsLibrary::decodeVIN($this->vin);
    }
}
