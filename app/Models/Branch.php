<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    use Publishable;

    protected $fillable = ['name', 'code', 'phone', 'email', 'address', 'city', 'state', 'manager_id', 'is_active', 'order'];

    protected $casts = ['is_active' => 'boolean'];

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function zones(): HasMany
    {
        return $this->hasMany(DeliveryZone::class);
    }
}
