<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class ProcessStep extends Model
{
    use Publishable;

    protected $fillable = ['number', 'title', 'text', 'icon', 'image', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
