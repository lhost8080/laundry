<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryZone extends Model
{
    use Publishable;

    protected $fillable = ['branch_id', 'name', 'areas', 'pickup_fee', 'delivery_fee', 'same_day', 'is_active'];

    protected $casts = [
        'areas' => 'array',
        'pickup_fee' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'same_day' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
