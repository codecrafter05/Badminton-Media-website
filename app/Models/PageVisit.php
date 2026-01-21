<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    protected $fillable = [
        'session_id',
        'visitor_id',
        'page_path',
        'page_name',
        'duration',
        'is_bounce',
        'is_returning',
        'ip_address',
        'user_agent',
        'device_type',
        'browser',
        'browser_version',
        'os',
        'referrer',
        'traffic_source',
        'country',
        'city',
        'visited_at',
    ];

    protected $casts = [
        'is_bounce' => 'boolean',
        'is_returning' => 'boolean',
        'visited_at' => 'datetime',
        'duration' => 'integer',
    ];
}
