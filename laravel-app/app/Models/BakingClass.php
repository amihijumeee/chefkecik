<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BakingClass extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'class_date',
        'available_slots',
        'image_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'class_date' => 'date',
            'available_slots' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}
