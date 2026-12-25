<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use Publishable;

    protected $fillable = [
        'title', 'slug', 'content', 'template', 'is_active',
        'meta_title', 'meta_description',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
