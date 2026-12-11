<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $table = 'destinations';
    protected $primaryKey = 'destination_id';

    protected $fillable = [
        'destination_name',
        'description',
        'location',
        'price',
        'capacity',
        'status',
        'category',
    ];

    protected $casts = [
        'price' => 'float',
        'capacity' => 'integer',
    ];

    public function images()
    {
        return $this->hasMany(DestinationImage::class, 'destination_id', 'destination_id');
    }

    public function facilities()
    {
        return $this->belongsToMany(
            Facility::class,
            'destination_facilities',
            'destination_id',
            'facility_id'
        )->withTimestamps();
    }

    public function timeSlots()
    {
        return $this->hasMany(TimeSlot::class, 'destination_id', 'destination_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'destination_id', 'destination_id');
    }

    public function arrivalRecords()
    {
        return $this->hasMany(ArrivalRecord::class, 'destination_id', 'destination_id');
    }

    public function vendors()
    {
        return $this->hasMany(Vendor::class, 'destination_id', 'destination_id');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'destination_id', 'destination_id');
    }

    public function safetyAlerts()
    {
        return $this->hasMany(SafetyAlert::class, 'destination_id', 'destination_id');
    }

    public function getCurrentBookedCountAttribute(): int
    {
        $upcomingSlots = $this->timeSlots()
            ->whereDate('slot_date', '>=', now()->toDateString())
            ->orderBy('slot_date')
            ->take(2)
            ->get();

        if ($upcomingSlots->isNotEmpty()) {
            $slotCap = $upcomingSlots->sum('capacity');
            $slotAvail = $upcomingSlots->sum('available_slots');
            $booked = max(0, $slotCap - $slotAvail);
            if ($slotCap > 0) {
                return (int) round(($booked / $slotCap) * $this->capacity);
            }
        }

        return (int) $this->reservations()
            ->whereIn('reservation_status', ['pending', 'confirmed'])
            ->sum('visitor_count');
    }

    public function getUtilizationPercentAttribute(): int
    {
        if ($this->capacity <= 0) {
            return 0;
        }
        return min(100, (int) round(($this->current_booked_count / $this->capacity) * 100));
    }

    public function getCrowdLevelAttribute(): string
    {
        if ($this->status !== 'available') {
            return ucfirst($this->status);
        }
        $pct = $this->utilization_percent;
        if ($pct >= 90) {
            return 'Near Capacity';
        }
        if ($pct >= 70) {
            return 'Moderate';
        }
        return 'Safe';
    }

    public function getAverageRatingAttribute(): float
    {
        $avg = $this->feedbacks()->avg('rating');
        return $avg ? round((float) $avg, 1) : 4.8;
    }

    public function getPrimaryImageAttribute(): string
    {
        $first = $this->images()->first();
        if ($first) {
            return $first->image_path;
        }
        return '/images/destinations/default.svg';
    }
}
