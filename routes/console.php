<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| AUTO ALPHA SCHEDULER
|--------------------------------------------------------------------------
|
| Jalan setiap hari jam 17:00
|
*/

Schedule::command('attendance:auto-alpha')
    ->dailyAt('17:00');