<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExerciseLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'exercise_type',
        'duration_minutes',
        'calories_burned',
        'exercise_date',
        'exercise_time',
        'notes',
    ];

    protected $casts = [
        'exercise_date' => 'date',
        'duration_minutes' => 'integer',
        'calories_burned' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
