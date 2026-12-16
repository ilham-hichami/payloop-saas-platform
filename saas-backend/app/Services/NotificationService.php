<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Subscription;

class NotificationService
{
    /**
     * ⚠️ Rappel : abonnement expire dans X jours
     */
    public static function remindExpiring(Subscription $sub, int $days): void
    {
        $company = $sub->company;
        if (!$company) return;

        Notification::create([
            'company_id' => $company->id,
            'type'       => 'subscription_expiring',
            'title'      => "⚠️ Votre abonnement expire dans {$days} jour(s)",
            'message'    => "Votre offre {$sub->plan->name} arrive à échéance le "
                            . $sub->end_date->format('d/m/Y')
                            . ". Renouvelez pour éviter toute interruption.",
            'icon'       => '⏰',
            'color'      => $days <= 1 ? 'red' : 'orange',
        ]);
    }

    /**
     * ❌ Abonnement expiré
     */
    public static function notifyExpired(Subscription $sub): void
    {
        $company = $sub->company;
        if (!$company) return;

        Notification::create([
            'company_id' => $company->id,
            'type'       => 'subscription_expired',
            'title'      => '❌ Votre abonnement a expiré',
            'message'    => "Votre offre {$sub->plan->name} a expiré le "
                            . $sub->end_date->format('d/m/Y')
                            . ". Renouvelez pour continuer à utiliser PAYLOOP.",
            'icon'       => '❌',
            'color'      => 'red',
        ]);
    }

    /**
     * ✅ Abonnement renouvelé
     */
    public static function notifyRenewed(Subscription $sub): void
    {
        $company = $sub->company;
        if (!$company) return;

        Notification::create([
            'company_id' => $company->id,
            'type'       => 'subscription_renewed',
            'title'      => '✅ Abonnement renouvelé',
            'message'    => "Votre offre {$sub->plan->name} est renouvelée jusqu'au "
                            . $sub->end_date->format('d/m/Y') . ".",
            'icon'       => '✅',
            'color'      => 'green',
        ]);
    }
}