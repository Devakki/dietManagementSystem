<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'payment_id',
        'meeting_number',
        'meeting_date',
        'weight',
        'height',
        'difficulties',
        'changes_needed',
        'weakness_notes',
        'general_notes',
        'status',
    ];

    protected $casts = [
        'meeting_date' => 'datetime',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'meeting_number' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function dietPlans(): HasMany
    {
        return $this->hasMany(DietPlan::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }
}
