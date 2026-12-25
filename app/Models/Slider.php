<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use Publishable;

    protected $fillable = [
        'subtitle', 'title', 'text', 'image', 'btn_text', 'btn_url', 'order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
