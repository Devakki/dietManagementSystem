<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DietReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'meal_type',
        'reminder_time',
        'is_active',
        'days_of_week',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'days_of_week' => 'array',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
