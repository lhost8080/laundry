<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Scheduled tasks
|--------------------------------------------------------------------------
| Shared-hosting friendly: a single cron entry
|   * * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
| drives everything below — including draining the queue so queued
| notifications are delivered without a long-running worker.
*/

Schedule::command('queue:work --stop-when-empty --max-time=55 --tries=3')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('subscriptions:renew')->dailyAt('06:00');
