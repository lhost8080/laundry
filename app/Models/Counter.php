<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    use Publishable;

    protected $fillable = ['label', 'value', 'suffix', 'icon', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
