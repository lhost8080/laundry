<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    protected $fillable = [
        'user_id', 'pricing_plan_id', 'plan_name', 'price', 'interval_days',
        'status', 'started_at', 'next_renewal_at', 'auto_renew',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'started_at' => 'date',
        'next_renewal_at' => 'date',
        'auto_renew' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PricingPlan::class, 'pricing_plan_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
