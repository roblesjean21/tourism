<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DestinationImage extends Model
{
    protected $table = 'destination_images';
    protected $primaryKey = 'image_id';

    protected $fillable = [
        'image_path',
        'destination_id',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id', 'destination_id');
    }
}
