<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use Publishable;

    protected $fillable = ['category', 'question', 'answer', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
