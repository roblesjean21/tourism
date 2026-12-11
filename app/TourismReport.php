<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TourismReport extends Model
{
    protected $table = 'tourism_reports';
    protected $primaryKey = 'report_id';

    protected $fillable = [
        'generated_by',
        'report_type',
        'title',
        'period_start',
        'period_end',
        'summary_json',
        'notes',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'summary_json' => 'array',
    ];

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by', 'user_id');
    }
}
