<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\Order;
use App\Observers\OrderObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Order::observe(OrderObserver::class);

        // Per-user (fallback per-IP) throttle for the mobile API.
        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(60)
            ->by($request->user()?->id ?: $request->ip()));

        // Share navigation + branding with every public-facing view. Guarded by
        // Schema::hasTable so the app still boots before migrations run.
        View::composer(['layouts.app', 'partials.*'], function ($view) {
            if (! Schema::hasTable('menus')) {
                $view->with(['primaryMenu' => null, 'footerServicesMenu' => null, 'footerLinksMenu' => null]);

                return;
            }

            $view->with([
                'primaryMenu' => Menu::location('primary'),
                'footerServicesMenu' => Menu::location('footer_services'),
                'footerLinksMenu' => Menu::location('footer_links'),
            ]);
        });
    }
}
