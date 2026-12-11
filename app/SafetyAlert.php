<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SafetyAlert extends Model
{
    protected $table = 'safety_alerts';
    protected $primaryKey = 'alert_id';

    protected $fillable = [
        'user_id',
        'destination_id',
        'title',
        'severity',
        'message',
        'policy_update',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class, 'destination_id', 'destination_id');
    }
}
