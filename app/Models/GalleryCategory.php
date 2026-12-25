<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalleryCategory extends Model
{
    use Publishable;

    protected $fillable = ['name', 'slug', 'order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
