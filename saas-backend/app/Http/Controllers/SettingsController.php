<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    /* =====================================================
       🏢 ENTREPRISE
    ===================================================== */
    public function getCompany(Request $request)
    {
        return response()->json($request->user()->company);
    }

    public function updateCompany(Request $request)
    {
        $company = $request->user()->company;

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:companies,email,' . $company->id,
            'phone'   => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'city'    => 'nullable|string|max:100',
            'ice'     => 'nullable|string|max:50',
        ]);

        $company->update($validated);

        return response()->json([
            'message' => 'Entreprise mise à jour',
            'data'    => $company->fresh(),
        ]);
    }

    /* =====================================================
       🔒 SÉCURITÉ
    ===================================================== */
    public function changePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => 'required|string',
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Mot de passe actuel incorrect',
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Mot de passe changé avec succès',
        ]);
    }

    /* =====================================================
       📊 OFFRE — UPGRADE
    ===================================================== */
    public function changePlan(Request $request)
    {
        $user    = $request->user();
        $company = $user->company;

        if (!$company) {
            return response()->json([
                'message' => 'Aucune entreprise associée à ce compte.'
            ], 400);
        }

        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $newPlan = Plan::findOrFail($validated['plan_id']);

        $subscription = $company->activeSubscription;

        $currentPlanId = $subscription?->plan_id ?? $company->plan_id;

        if ($newPlan->id == $currentPlanId) {
            return response()->json([
                'message' => 'Vous êtes déjà sur cette offre.'
            ], 400);
        }

        if ($newPlan->id < $currentPlanId) {
            return response()->json([
                'message' => 'Utilisez /settings/plan/downgrade pour un downgrade.'
            ], 422);
        }

        $invoice = Invoice::where('company_id', $company->id)
            ->where('plan_id', $newPlan->id)
            ->where('status', Invoice::STATUS_PENDING)
            ->latest()
            ->first();

        if (!$invoice) {
            try {
                $invoice = Invoice::create([
                    'company_id' => $company->id,
                    'plan_id'    => $newPlan->id,
                    'amount'     => $newPlan->price,
                    'currency'   => 'MAD',
                    'status'     => Invoice::STATUS_PENDING,
                ]);

                Log::info('Invoice créée', ['id' => $invoice->id]);

            } catch (\Exception $e) {
                Log::error('Erreur création invoice', [
                    'error' => $e->getMessage(),
                ]);

                return response()->json([
                    'message' => 'Erreur création facture: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'invoice_id' => $invoice->id,
            'amount'     => $invoice->amount,
            'plan_name'  => $newPlan->name,
            'message'    => 'Facture créée.',
        ]);
    }

    /* =====================================================
       📉 OFFRE — DOWNGRADE
    ===================================================== */
    public function downgradePlan(Request $request)
    {
        $user    = $request->user();
        $company = $user->company;

        if (!$company) {
            return response()->json([
                'message' => 'Aucune entreprise associée à ce compte.'
            ], 400);
        }

        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $newPlan = Plan::findOrFail($validated['plan_id']);

        $subscription = $company->activeSubscription;

        if (!$subscription) {
            return response()->json([
                'message' => 'Aucun abonnement actif.'
            ], 404);
        }

        $currentPlanId = $subscription->plan_id;

        if ($newPlan->id >= $currentPlanId) {
            return response()->json([
                'message' => 'Utilisez le paiement pour un upgrade.'
            ], 422);
        }

        if ($subscription->pending_plan_id == $newPlan->id) {
            return response()->json([
                'message'      => 'Downgrade déjà programmé.',
                'effective_at' => $subscription->pending_plan_effective_at?->toDateString(),
            ]);
        }

        $effectiveAt = $subscription->end_date
            ? Carbon::parse($subscription->end_date)
            : Carbon::parse($subscription->start_date)->addMonthNoOverflow();

        try {
            $subscription->update([
                'pending_plan_id'           => $newPlan->id,
                'pending_plan_effective_at' => $effectiveAt,
            ]);

            Log::info('Downgrade programmé', [
                'company_id'   => $company->id,
                'from_plan'    => $currentPlanId,
                'to_plan'      => $newPlan->id,
                'effective_at' => $effectiveAt->toDateString(),
            ]);

            return response()->json([
                'message'      => 'Downgrade programmé',
                'plan_name'    => $newPlan->name,
                'effective_at' => $effectiveAt->toDateString(),
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur downgrade', ['error' => $e->getMessage()]);

            return response()->json([
                'message' => 'Erreur lors de la programmation: ' . $e->getMessage()
            ], 500);
        }
    }

    /* =====================================================
       🔄 RENOUVELLEMENT ABONNEMENT PAYLOOP
       Crée une invoice PENDING pour prolonger l'abonnement
    ===================================================== */
    public function renewSubscription(Request $request)
    {
        $user    = $request->user();
        $company = $user->company;

        if (!$company) {
            return response()->json([
                'message' => 'Aucune entreprise associée à ce compte.'
            ], 400);
        }

        $subscription = $company->activeSubscription;

        if (!$subscription) {
            return response()->json([
                'message' => 'Aucun abonnement actif.'
            ], 404);
        }

        // ✅ Cherche une invoice PENDING existante
        $invoice = Invoice::where('company_id', $company->id)
            ->where('plan_id', $subscription->plan_id)
            ->where('status', Invoice::STATUS_PENDING)
            ->latest()
            ->first();

        if (!$invoice) {
            try {
                $invoice = Invoice::create([
                    'company_id' => $company->id,
                    'plan_id'    => $subscription->plan_id,
                    'amount'     => $subscription->plan->price,
                    'currency'   => 'MAD',
                    'status'     => Invoice::STATUS_PENDING,
                ]);

                Log::info('Invoice renouvellement créée', ['id' => $invoice->id]);

            } catch (\Exception $e) {
                Log::error('Erreur invoice renouvellement', [
                    'error' => $e->getMessage()
                ]);

                return response()->json([
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'invoice_id' => $invoice->id,
            'amount'     => $invoice->amount,
            'plan_name'  => $subscription->plan->name,
        ]);
    }

    /* =====================================================
       🗑️ DANGER ZONE
    ===================================================== */
    public function deleteAccount(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'confirmation' => 'required|string|in:SUPPRIMER',
            'password'     => 'required|string',
        ]);

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Mot de passe incorrect',
            ], 422);
        }

        DB::beginTransaction();

        try {
            $company = $user->company;
            if ($company) {
                $company->delete();
            }

            $user->tokens()->delete();
            $user->delete();

            DB::commit();

            return response()->json([
                'message' => 'Compte supprimé avec succès',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur suppression: ' . $e->getMessage());

            return response()->json([
                'message' => 'Erreur lors de la suppression',
            ], 500);
        }
    }
}