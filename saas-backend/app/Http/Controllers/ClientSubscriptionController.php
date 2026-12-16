<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientSubscription;
use App\Models\ClientInvoice;
use App\Models\Client;
use App\Models\Notification;
use Carbon\Carbon;

class ClientSubscriptionController extends Controller
{

    public function index(Request $request)
    {
        $subscriptions = ClientSubscription::where(
            'company_id',
            $request->user()->company_id
        )->with('client')->get();

        return response()->json($subscriptions);
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'name'          => 'required|string',
            'description'   => 'nullable|string',
            'amount'        => 'required|numeric|min:0',
            'billing_cycle' => 'required|string',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after:start_date',
        ]);

        $client = Client::where('id', $request->client_id)
            ->where('company_id', $request->user()->company_id)
            ->firstOrFail();

        $subscription = ClientSubscription::create([
            'company_id'    => $request->user()->company_id,
            'client_id'     => $request->client_id,
            'name'          => $request->name,
            'description'   => $request->description,
            'amount'        => $request->amount,
            'billing_cycle' => $request->billing_cycle,
            'start_date'    => $request->start_date,
            'end_date'      => $request->end_date,
            'status'        => 'active',
        ]);

        
        $invoice = $this->generateInvoice(
            $request->user()->company_id,
            $subscription
        );

       
        try {
            Notification::create([
                'company_id' => $request->user()->company_id,
                'type'       => 'subscription_created',
                'title'      => '📅 Nouvel abonnement',
                'message'    => $client->first_name . ' ' . $client->last_name
                                . ' a souscrit à "' . $request->name . '"'
                                . ' (' . number_format($request->amount, 0) . ' DH)',
                'icon'       => '📅',
                'color'      => 'purple',
                'data'       => [
                    'subscription_id' => $subscription->id,
                    'invoice_id'      => $invoice->id,
                ],
            ]);

            \Log::info('✅ Notification créée: subscription_created');

        } catch (\Exception $e) {
            \Log::error('❌ Erreur notif: ' . $e->getMessage());
        }

       
        \Log::info('=== DEBUT ENVOI EMAIL ===');
        \Log::info('Client ID: ' . $client->id);
        \Log::info('Client email: ' . ($client->email ?? 'NULL'));
        \Log::info('Invoice: ' . $invoice->invoice_number);
        \Log::info('Payment URL: ' . config('app.frontend_url') . '/pay/' . $invoice->payment_token);

        if ($client && $client->email) {
            try {
                \Mail::to($client->email)
                    ->send(new \App\Mail\ClientInvoiceCreated($invoice, $client));

                \Log::info('✅ Email envoyé à ' . $client->email);
            } catch (\Exception $e) {
                \Log::error('❌ Erreur envoi email: ' . $e->getMessage());
            }
        } else {
            \Log::warning('⚠️ Client ma-3ndo-ch email');
        }

        \Log::info('=== FIN ENVOI EMAIL ===');

        return response()->json([
            'message'         => 'Abonnement créé + Facture générée + Email envoyé',
            'data'            => $subscription->load('client'),
            'invoice'         => $invoice->load('client'),
            'invoice_created' => true,
        ], 201);
    }


    
    private function generateInvoice($companyId, ClientSubscription $subscription)
    {
        $amount = (float) $subscription->amount;
        $tax    = 0;
        $total  = $amount;

        $year = date('Y');

        $lastInvoice = ClientInvoice::where('company_id', $companyId)
            ->whereYear('created_at', $year)
            ->where('invoice_number', 'LIKE', "INV-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        if ($lastInvoice) {
            $parts = explode('-', $lastInvoice->invoice_number);
            $lastNumber = (int) end($parts);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $invoiceNumber = 'INV-' . $year . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);


        $attempts = 0;
        while (ClientInvoice::where('invoice_number', $invoiceNumber)->exists() && $attempts < 100) {
            $newNumber++;
            $invoiceNumber = 'INV-' . $year . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
            $attempts++;
        }

        $paymentToken = \Illuminate\Support\Str::random(64);

        return ClientInvoice::create([
            'company_id'              => $companyId,
            'client_id'               => $subscription->client_id,
            'client_subscription_id'  => $subscription->id,
            'invoice_number'          => $invoiceNumber,
            'payment_token'           => $paymentToken,
            'amount'                  => $amount,
            'tax'                     => $tax,
            'total'                   => $total,
            'status'                  => 'pending',
            'issue_date'              => now(),
            'due_date'                => $subscription->end_date,
            'notes'                   => "Facture générée automatiquement pour l'abonnement : {$subscription->name}",
        ]);
    }


   
    public function show(Request $request, $id)
    {
        $subscription = ClientSubscription::where('company_id', $request->user()->company_id)
            ->with('client')
            ->find($id);

        if (!$subscription) {
            return response()->json([
                'message' => 'Subscription introuvable'
            ], 404);
        }

        return response()->json($subscription);
    }


    public function update(Request $request, $id)
    {
        $subscription = ClientSubscription::where('company_id', $request->user()->company_id)
            ->findOrFail($id);

        $request->validate([
            'name'          => 'sometimes|required|string',
            'description'   => 'nullable|string',
            'amount'        => 'nullable|numeric',
            'billing_cycle' => 'nullable|string',
            'start_date'    => 'nullable|date',
            'end_date'      => 'nullable|date',
            'status'        => 'nullable|in:active,inactive,expired,cancelled',
        ]);

        $subscription->update($request->only([
            'name',
            'description',
            'amount',
            'billing_cycle',
            'start_date',
            'end_date',
            'status',
        ]));

        $invoice = ClientInvoice::where('client_subscription_id', $subscription->id)
            ->where('status', '!=', 'paid')
            ->first();

        if ($invoice) {
            $amount = (float) $subscription->amount;
            $tax    = 0;
            $total  = $amount;

            $invoice->update([
                'amount'   => $amount,
                'tax'      => $tax,
                'total'    => $total,
                'due_date' => $subscription->end_date,
            ]);
        }
        try {
            Notification::create([
                'company_id' => $request->user()->company_id,
                'type'       => 'subscription_updated',
                'title'      => '✏️ Abonnement modifié',
                'message'    => 'L\'abonnement "' . $subscription->name . '" a été modifié',
                'icon'       => '✏️',
                'color'      => 'orange',
                'data'       => ['subscription_id' => $subscription->id],
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur notif: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Subscription mise à jour',
            'data'    => $subscription,
        ]);
    }
    public function destroy(Request $request, $id)
    {
        $subscription = ClientSubscription::where('company_id', $request->user()->company_id)
            ->findOrFail($id);

        $subscriptionName = $subscription->name;   
        $subscriptionId   = $subscription->id;

        $subscription->delete();

        try {
            Notification::create([
                'company_id' => $request->user()->company_id,
                'type'       => 'subscription_deleted',
                'title'      => '❌ Abonnement supprimé',
                'message'    => 'L\'abonnement "' . $subscriptionName . '" a été supprimé',
                'icon'       => '❌',
                'color'      => 'red',
                'data'       => ['subscription_id' => $subscriptionId],
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur notif: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Subscription supprimée'
        ]);
    }
}