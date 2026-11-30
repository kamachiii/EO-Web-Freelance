<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Retensi hanya berjalan setelah klien menetapkan durasi penyimpanan.
Schedule::command('inquiries:prune')
    ->dailyAt('03:00')
    ->withoutOverlapping()
    ->when(fn (): bool => filled(config('site.inquiry_retention_days')));
