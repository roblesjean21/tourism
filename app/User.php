<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'full_name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public const ROLES = [
        'tourist' => 'Tourist / Visitor',
        'admin_lgu' => 'Admin / LGU',
        'vendor' => 'Local Vendor',
        'destination_manager' => 'Destination Manager',
        'safety_personnel' => 'Safety / Emergency',
    ];

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? ucfirst(str_replace('_', ' ', $this->role));
    }

    public function dashboardRoute(): string
    {
        switch ($this->role) {
            case 'admin_lgu':
                return route('lgu.dashboard');
            case 'destination_manager':
                return route('manager.dashboard');
            case 'vendor':
                return route('vendor.dashboard');
            case 'safety_personnel':
                return route('safety.dashboard');
            default:
                return route('tourist.bookings');
        }
    }

    public function touristProfile()
    {
        return $this->hasOne(TouristProfile::class, 'user_id', 'user_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'user_id', 'user_id');
    }

    public function arrivalRecords()
    {
        return $this->hasMany(ArrivalRecord::class, 'user_id', 'user_id');
    }

    public function vendor()
    {
        return $this->hasOne(Vendor::class, 'user_id', 'user_id');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'user_id', 'user_id');
    }

    public function safetyAlerts()
    {
        return $this->hasMany(SafetyAlert::class, 'user_id', 'user_id');
    }

    public function tourismReports()
    {
        return $this->hasMany(TourismReport::class, 'generated_by', 'user_id');
    }
}
