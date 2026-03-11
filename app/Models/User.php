<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'hourly_rate',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'hourly_rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function assignedWorkOrders()
    {
        return $this->hasMany(MaintenanceRecord::class, 'assigned_technician_id');
    }

    public function timeClockEntries()
    {
        return $this->hasMany(TimeClockEntry::class);
    }

    public function currentClockEntry()
    {
        return $this->hasOne(TimeClockEntry::class)->whereNull('clock_out')->latest();
    }

    // Helper methods
    public function isTechnician()
    {
        return $this->role === 'technician';
    }

    public function isManager()
    {
        return in_array($this->role, ['manager', 'admin']);
    }

    public function isClockedIn()
    {
        return $this->currentClockEntry()->exists();
    }
}
