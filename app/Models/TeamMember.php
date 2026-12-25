<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use Publishable;

    protected $fillable = [
        'name', 'slug', 'role', 'photo', 'bio', 'phone',
        'email', 'socials', 'order', 'is_active',
    ];

    protected $casts = [
        'socials' => 'array',
        'is_active' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
