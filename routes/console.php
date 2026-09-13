<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('deals:sync-promo-prices', function () {
    \App\Services\DealService::syncAllPromoPrices();
    $this->info('Product promo prices synchronized with active deals.');
})->purpose('Synchronize product promo_price with active running deals and delete expired discounts');

\Illuminate\Support\Facades\Schedule::command('deals:sync-promo-prices')->everyMinute();
