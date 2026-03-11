<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeClockEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'maintenance_record_id',
        'clock_in',
        'clock_out',
        'total_minutes',
        'pay_amount',
        'notes',
    ];

    protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
        'total_minutes' => 'integer',
        'pay_amount' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workOrder()
    {
        return $this->belongsTo(MaintenanceRecord::class, 'maintenance_record_id');
    }

    // Helper methods
    public function calculateTotalMinutes()
    {
        if ($this->clock_out && $this->clock_in) {
            return $this->clock_in->diffInMinutes($this->clock_out);
        }
        return null;
    }

    public function calculatePayAmount()
    {
        if ($this->total_minutes && $this->user && $this->user->hourly_rate) {
            $hours = $this->total_minutes / 60;
            return round($hours * $this->user->hourly_rate, 2);
        }
        return null;
    }

    public function clockOut()
    {
        $this->clock_out = now();
        $this->total_minutes = $this->calculateTotalMinutes();
        $this->pay_amount = $this->calculatePayAmount();
        $this->save();
    }

    public function isActive()
    {
        return is_null($this->clock_out);
    }

    public function getDurationAttribute()
    {
        if ($this->isActive()) {
            $minutes = $this->clock_in->diffInMinutes(now());
        } else {
            $minutes = $this->total_minutes;
        }

        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        return sprintf('%dh %dm', $hours, $mins);
    }
}
