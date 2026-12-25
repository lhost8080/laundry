<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use Publishable;

    protected $fillable = ['name', 'logo', 'url', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
