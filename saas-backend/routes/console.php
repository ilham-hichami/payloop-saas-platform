<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/* =====================================================
   ✅ SCHEDULER — PAYLOOP
===================================================== */

// ⏰ Rappels (7j / 3j / 1j)
Schedule::command('subscriptions:send-reminders')->dailyAt('09:00');

// ❌ Expiration des abonnements
Schedule::command('subscriptions:expire')->dailyAt('00:05');

// 📉 Appliquer les downgrades programmés
Schedule::command('plans:apply-pending')->dailyAt('00:10');