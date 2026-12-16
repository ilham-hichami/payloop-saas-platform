<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class ExpireSubscriptions extends Command
{
    protected $signature   = 'subscriptions:expire';
    protected $description = 'Marque les abonnements expirés et notifie';

    public function handle()
    {
        $today = now()->startOfDay();

        $subs = Subscription::where('status', 'active')
            ->whereNotNull('end_date')
            ->where('end_date', '<', $today)
            ->with(['company', 'plan'])
            ->get();

        foreach ($subs as $sub) {
            $sub->update(['status' => 'expired']);

            if (!$sub->expired_notified_at) {
                NotificationService::notifyExpired($sub);
                $sub->update(['expired_notified_at' => now()]);
            }
        }

        $this->info("✅ {$subs->count()} abonnement(s) expiré(s).");
        return 0;
    }
}