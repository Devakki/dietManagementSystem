<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'service',
        'pricing_package_id',
        'current_weight',
        'target_weight',
        'age',
        'gender',
        'health_conditions',
        'source',
        'message',
        'status',
        'notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'health_conditions' => 'array',
        'current_weight' => 'decimal:2',
        'target_weight' => 'decimal:2',
        'age' => 'integer',
    ];

    /**
     * Get the pricing package associated with this inquiry.
     */
    public function pricingPackage(): BelongsTo
    {
        return $this->belongsTo(PricingPackage::class);
    }

    /**
     * Calculate weight loss goal.
     */
    public function getWeightLossGoalAttribute(): ?float
    {
        if ($this->current_weight && $this->target_weight) {
            return $this->current_weight - $this->target_weight;
        }
        return null;
    }
}
