<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventGallery extends Model
{
    protected $fillable = [
        'title',
        'event_type',
        'event_date',
        'description',
        'images',
        'is_published',
    ];

    protected $casts = [
        'event_date' => 'date',
        'images' => 'array',
        'is_published' => 'boolean',
    ];
}
