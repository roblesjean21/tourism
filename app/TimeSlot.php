<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $table = 'time_slots';
    protected $primaryKey = 'slot_id';

    protected $fillable = [
        'slot_date',
        'start_time',
        'end_time',
        'capacity',
        'available_slots',
        'destination_id',
    ];

    protected $casts = [
        'slot_date' => 'date',
        'capacity' => 'integer',
        'available_slots' => 'integer',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id', 'destination_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'slot_id', 'slot_id');
    }
}
