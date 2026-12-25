<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use Publishable;

    protected $fillable = ['section', 'title', 'text', 'icon', 'image', 'link', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeSection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section);
    }
}
