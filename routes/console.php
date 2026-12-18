<?php

use App\Services\DuesBillingService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Minishlink\WebPush\VAPID;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('webpush:generate-keys', function (): void {
    $keys = VAPID::createVapidKeys();

    $this->line('VAPID_PUBLIC_KEY='.$keys['publicKey']);
    $this->line('VAPID_PRIVATE_KEY='.$keys['privateKey']);
})->purpose('Generate VAPID keys for browser push notifications');

Artisan::command('dues:run-cycle', function (DuesBillingService $billing): void {
    $result = $billing->runDaily();
    $this->info("Tagihan diterbitkan: {$result['issued']}; pengingat: {$result['reminders']}; terlambat: {$result['overdue']}.");
})->purpose('Generate recurring dues and send due notifications');

Schedule::command('dues:run-cycle')->dailyAt('00:10')->withoutOverlapping();
