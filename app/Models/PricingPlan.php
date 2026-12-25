<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    use Publishable;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'period', 'interval_days',
        'is_subscription', 'image', 'features', 'is_featured', 'btn_text',
        'btn_url', 'order', 'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_subscription' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
