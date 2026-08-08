<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    DB::table('messages')
        ->where('created_at', '<', now()->subDays(30))
        ->delete();
})->daily();

Schedule::command('ads:check-expired')->daily();