<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ButtonClick extends Model
{
    protected $fillable = [
        'session_id',
        'visitor_id',
        'button_type',
        'button_text',
        'page_path',
        'related_id',
        'related_name',
        'url',
        'ip_address',
        'clicked_at',
    ];

    protected $casts = [
        'clicked_at' => 'datetime',
    ];
}
