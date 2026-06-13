<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    protected $fillable = [
        'service_request_id',
        'task_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'venue',
        'status',
        'color_code'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
