<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $table = 'facilities';
    protected $primaryKey = 'facility_id';

    protected $fillable = [
        'facility_name',
    ];

    public function destinations()
    {
        return $this->belongsToMany(
            Destination::class,
            'destination_facilities',
            'facility_id',
            'destination_id'
        )->withTimestamps();
    }
}
