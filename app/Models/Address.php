<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    protected $fillable = [
        'user_id', 'label', 'contact_name', 'phone', 'address', 'city',
        'state', 'lga', 'latitude', 'longitude', 'type', 'is_default',
    ];

    protected $casts = ['is_default' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function fullAddress(): string
    {
        return collect([$this->address, $this->lga, $this->city, $this->state])->filter()->join(', ');
    }
}
