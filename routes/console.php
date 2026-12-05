<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduler: jalankan pembuatan tagihan bulanan otomatis setiap awal bulan jam 00:01
Schedule::command('invoices:generate')->monthlyOn(1, '00:01');
