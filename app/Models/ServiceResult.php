<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceResult extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'device_name',
        'device_type',
        'issue',
        'solution',
        'before_image_path',
        'after_image_path',
        'completed_at',
        'sort_order',
        'is_visible',
        'notes',
    ];

    protected $casts = [
        'completed_at' => 'date',
        'is_visible' => 'boolean',
    ];
}
