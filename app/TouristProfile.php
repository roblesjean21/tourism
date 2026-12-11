<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TouristProfile extends Model
{
    protected $table = 'tourist_profiles';
    protected $primaryKey = 'profile_id';

    protected $fillable = [
        'contact_number',
        'address',
        'profile_picture',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
