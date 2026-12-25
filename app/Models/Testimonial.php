<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use Publishable;

    protected $fillable = ['name', 'role', 'avatar', 'rating', 'content', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
