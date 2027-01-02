<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pembersihan/anonimisasi data warga otomatis setiap hari pukul 02.00 WITA untuk retensi UU PDP (365 hari).
Schedule::command('pdp:bersihkan --hari=365')->timezone('Asia/Makassar')->dailyAt('02:00');
