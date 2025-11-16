<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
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
}
