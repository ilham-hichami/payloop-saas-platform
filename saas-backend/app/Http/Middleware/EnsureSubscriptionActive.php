<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureSubscriptionActive
{
    /**
     * ✅ Routes autorisées même si expiré
     *    (pour permettre le renouvellement)
     */
    protected array $allowedRoutes = [
        'settings.*',
        'payments.*',
        'pay',
        'logout',
        'me',
        'plans.*',
        'notifications.*',
        'subscription.renew',
    ];

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user || !$user->company) {
            return $next($request);
        }

        // ✅ Routes autorisées → laisser passer
        foreach ($this->allowedRoutes as $pattern) {
            if ($request->routeIs($pattern)) {
                return $next($request);
            }
        }

        $subscription = $user->company->activeSubscription;

        // ❌ Pas de subscription
        if (!$subscription) {
            return response()->json([
                'message'               => 'Aucun abonnement actif.',
                'subscription_required' => true,
            ], 402);
        }

        // ❌ Expirée
        if ($subscription->isExpired()) {
            return response()->json([
                'message'              => 'Votre abonnement a expiré. Veuillez le renouveler.',
                'subscription_expired' => true,
                'end_date'             => $subscription->end_date?->toDateString(),
            ], 402);
        }

        return $next($request);
    }
}