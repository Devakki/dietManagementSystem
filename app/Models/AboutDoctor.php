<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutDoctor extends Model
{
    protected $table = 'about_doctor';

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'mission',
        'vision',
        'image',
        'qualifications',
        'expertise',
        'years_experience',
        'clients_served',
        'rating',
        'total_reviews',
        'is_active',
    ];

    protected $casts = [
        'qualifications' => 'array',
        'expertise' => 'array',
        'is_active' => 'boolean',
        'rating' => 'decimal:1',
    ];
}
