<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Live price updates — hits CoinGecko every 2 minutes.
// CoinGecko's free tier allows ~30 calls/minute, so we stay well under the limit.
Schedule::command('coins:update-prices')
    ->everyTwoMinutes()
    ->withoutOverlapping()
    ->runInBackground();
