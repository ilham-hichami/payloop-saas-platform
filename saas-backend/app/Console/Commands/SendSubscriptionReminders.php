<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendSubscriptionReminders extends Command
{
    protected $signature   = 'subscriptions:send-reminders';
    protected $description = 'Envoie les rappels (7j / 3j / 1j) avant expiration';

    public function handle()
    {
        $today = now()->startOfDay();

        $subs = Subscription::where('status', 'active')
            ->whereNotNull('end_date')
            ->where('end_date', '>=', $today)
            ->with(['company', 'plan'])
            ->get();

        $sent = 0;

        foreach ($subs as $sub) {
            $days = (int) $today->diffInDays($sub->end_date, false);

            // ⏰ 7 jours (entre 4 et 7)
            if ($days <= 7 && $days > 3 && !$sub->reminder_7_sent_at) {
                NotificationService::remindExpiring($sub, 7);
                $sub->update(['reminder_7_sent_at' => now()]);
                $sent++;
            }
            // ⏰ 3 jours (entre 2 et 3)
            elseif ($days <= 3 && $days > 1 && !$sub->reminder_3_sent_at) {
                NotificationService::remindExpiring($sub, 3);
                $sub->update(['reminder_3_sent_at' => now()]);
                $sent++;
            }
            // 🚨 1 jour
            elseif ($days <= 1 && $days >= 0 && !$sub->reminder_1_sent_at) {
                NotificationService::remindExpiring($sub, 1);
                $sub->update(['reminder_1_sent_at' => now()]);
                $sent++;
            }
        }

        $this->info("✅ {$sent} rappel(s) envoyé(s).");
        return 0;
    }
}