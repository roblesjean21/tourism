<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ArrivalRecord extends Model
{
    protected $table = 'arrival_records';
    protected $primaryKey = 'arrival_id';

    protected $fillable = [
        'actual_visitors',
        'arrival_time',
        'arrival_status',
        'user_id',
        'reservation_id',
        'destination_id',
    ];

    protected $casts = [
        'actual_visitors' => 'integer',
        'arrival_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id', 'reservation_id');
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id', 'destination_id');
    }
}
