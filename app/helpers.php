<?php

use App\Models\Module;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

if (! function_exists('setting')) {
    /**
     * Read a site setting by key with an optional fallback.
     */
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('module_enabled')) {
    /**
     * Whether a feature module is switched on in the admin panel.
     */
    function module_enabled(string $key): bool
    {
        return Module::enabled($key);
    }
}

if (! function_exists('money')) {
    /**
     * Format a value as Nigerian Naira (or the configured currency symbol).
     */
    function money($amount, bool $withSymbol = true): string
    {
        $symbol = setting('currency_symbol', config('xlaundry.currency_symbol', '₦'));
        $formatted = number_format((float) $amount, 2);

        return $withSymbol ? $symbol.$formatted : $formatted;
    }
}

if (! function_exists('theme_asset')) {
    /**
     * Resolve a bundled theme asset from public/assets.
     */
    function theme_asset(string $path): string
    {
        return asset('assets/'.ltrim($path, '/'));
    }
}

if (! function_exists('media')) {
    /**
     * Resolve an uploaded media path. Falls back to a bundled theme asset
     * when the stored value points at assets/, or to a placeholder.
     *
     * @param  string|null  $path   Stored path (storage disk) or theme asset path.
     * @param  string|null  $fallback  Theme asset path used when $path is empty.
     */
    function media(?string $path, ?string $fallback = null): string
    {
        if (blank($path)) {
            return $fallback ? theme_asset($fallback) : theme_asset('img/normal/placeholder.png');
        }

        // Absolute URL already.
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        // Bundled theme asset shipped with the template.
        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }

        // Uploaded file on the public storage disk.
        return Storage::disk('public')->url($path);
    }
}
