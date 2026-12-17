<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_email',
        'customer_phone',
        'event_type',
        'event_date',
        'event_time',
        'number_of_guests',
        'message',
        'image_path',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'event_date' => 'date',
        'number_of_guests' => 'integer',
    ];
}
