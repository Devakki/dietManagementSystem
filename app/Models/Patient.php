<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Patient extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'name',
        'password',
        'gender',
        'mobile_number',
        'age',
        'weight',
        'height',
        'remark',
        'remaining_visits',
        'goal_type',
        'target_weight',
        'health_goal',
        'goal_start_date',
        'goal_target_date',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'age' => 'integer',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'remaining_visits' => 'integer',
        'target_weight' => 'decimal:2',
        'goal_start_date' => 'date',
        'goal_target_date' => 'date',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }

    public function dietPlans(): HasMany
    {
        return $this->hasMany(DietPlan::class);
    }

    public function activePayment()
    {
        return $this->payments()->where('status', 'pending')->latest()->first();
    }

    public function exerciseLogs(): HasMany
    {
        return $this->hasMany(ExerciseLog::class);
    }

    public function queries(): HasMany
    {
        return $this->hasMany(PatientQuery::class);
    }

    public function dietReminders(): HasMany
    {
        return $this->hasMany(DietReminder::class);
    }

    public function getProgressData()
    {
        return $this->meetings()
            ->where('status', 'completed')
            ->orderBy('meeting_date')
            ->get(['meeting_date', 'weight', 'height'])
            ->map(function($meeting) {
                return [
                    'date' => $meeting->meeting_date->format('Y-m-d'),
                    'weight' => (float) $meeting->weight,
                    'height' => (float) $meeting->height,
                ];
            });
    }
}
