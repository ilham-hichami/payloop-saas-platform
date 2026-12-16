<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
   
    public function pay(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'method'     => 'nullable|string',
        ]);

        return $this->processPayment($request);
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_id'     => 'required|exists:invoices,id',
            'method'         => 'required|string',
            'transaction_id' => 'nullable|string',
        ]);

        return $this->processPayment($request);
    }

    private function processPayment(Request $request)
    {
        $user    = auth()->user();
        $company = $user->company;

        if (!$company) {
            return response()->json([
                'message' => 'Aucune entreprise associée à ce compte.'
            ], 400);
        }

        $invoice = Invoice::with('plan')->findOrFail($request->invoice_id);

        if ($invoice->company_id != $company->id) {
            return response()->json([
                'message' => 'Non autorisé.'
            ], 403);
        }

        if ($invoice->status === 'paid') {
            return response()->json([
                'message'      => 'Cette facture est déjà payée.',
                'already_paid' => true,
            ], 200);
        }

        DB::beginTransaction();

        try {
            $transactionId = $request->transaction_id ?? ('TXN-' . uniqid());

            $invoice->update([
                'status'         => 'paid',
                'method'         => $request->method ?? 'card',
                'transaction_id' => $transactionId,
                'paid_at'        => now(),
            ]);

            $payment = Payment::create([
                'invoice_id'     => $invoice->id,
                'amount'         => $invoice->amount,
                'method'         => $request->method ?? 'card',
                'status'         => 'success',
                'transaction_id' => $transactionId,
            ]);
            $subscription = Subscription::where('company_id', $company->id)
                ->where('status', 'active')
                ->latest()
                ->first();

            if ($subscription) {
                $subscription->update([
                    'plan_id'    => $invoice->plan_id,
                    'start_date' => now()->toDateString(),
                    'end_date'   => now()->addMonth()->toDateString(),
                    'status'     => 'active',
                    'pending_plan_id'           => null,
                    'pending_plan_effective_at' => null,
                ]);
            }

            
            $company->update([
                'plan_id' => $invoice->plan_id,
            ]);

            
            try {
                \App\Models\Notification::create([
                    'company_id' => $company->id,
                    'type'       => 'payment_success',
                    'title'      => '✅ Paiement réussi',
                    'message'    => 'Votre offre ' . $invoice->plan->name . ' est activée.',
                    'icon'       => '✅',
                    'color'      => 'green',
                ]);
            } catch (\Exception $e) {
                Log::warning('Notif payment: ' . $e->getMessage());
            }

            DB::commit();

            $subscription = $company->fresh()->activeSubscription()
                ->with('plan')
                ->first();

            return response()->json([
                'success'      => true,
                'message'      => 'Paiement enregistré avec succès.',
                'payment'      => $payment,
                'invoice_id'   => $invoice->id,
                'plan_id'      => $invoice->plan_id,
                'plan_name'    => $invoice->plan->name,
                'plan'         => $subscription?->plan,
                'subscription' => $subscription,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur paiement', [
                'error'      => $e->getMessage(),
                'invoice_id' => $invoice->id,
            ]);

            return response()->json([
                'message' => 'Erreur lors du paiement: ' . $e->getMessage()
            ], 500);
        }
    }

   
    public function index()
    {
        $user    = auth()->user();
        $company = $user->company;

        if (!$company) {
            return response()->json([]);
        }

        $payments = Payment::with('invoice')
            ->whereHas('invoice', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->latest()
            ->get();

        return response()->json($payments);
    }
}