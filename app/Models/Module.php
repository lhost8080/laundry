<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Module extends Model
{
    protected $fillable = [
        'key', 'name', 'group', 'description', 'icon',
        'is_enabled', 'is_core', 'order',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_core' => 'boolean',
    ];

    public const CACHE_KEY = 'xlaundry.modules';

    /** key => is_enabled map (cached). */
    public static function map(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return static::query()->pluck('is_enabled', 'key')->toArray();
        });
    }

    public static function enabled(string $key): bool
    {
        $map = static::map();

        // Unknown modules default to enabled so new features aren't hidden by accident.
        return $map[$key] ?? true;
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flush());
        static::deleted(fn () => static::flush());
    }
}
