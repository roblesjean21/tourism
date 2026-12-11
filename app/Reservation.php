<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'reservation_id';

    protected $fillable = [
        'visitor_count',
        'total_amount',
        'reservation_status',
        'booking_date',
        'booking_reference',
        'slot_id',
        'destination_id',
        'user_id',
    ];

    protected $casts = [
        'visitor_count' => 'integer',
        'total_amount' => 'float',
        'booking_date' => 'datetime',
    ];

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class, 'slot_id', 'slot_id');
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id', 'destination_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function arrivalRecord()
    {
        return $this->hasOne(ArrivalRecord::class, 'reservation_id', 'reservation_id');
    }
}
