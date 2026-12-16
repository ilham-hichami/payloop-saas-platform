<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientPayment;
use App\Models\ClientInvoice;
use App\Models\Notification;
use Illuminate\Support\Str;

class ClientPaymentController extends Controller
{
    public function index(Request $request)
    { 
        $payments = ClientPayment::where('company_id', $request->user()->company_id)
            ->with('invoice.client')
            ->latest()
            ->get();

        return response()->json($payments);
    }

    public function show(Request $request, $id)
    {
        $payment = ClientPayment::where('company_id', $request->user()->company_id)
            ->with('invoice.client')
            ->findOrFail($id);
    
        return response()->json($payment);
    }

    public function showInvoiceByToken($token)
    {
        $invoice = ClientInvoice::where('payment_token', $token)
            ->with('client', 'subscription')
            ->first();

        if (!$invoice) {
            return response()->json([
                'message' => 'Facture introuvable'
            ], 404);
        }

        if ($invoice->status === 'paid') {
            return response()->json([
                'message' => 'Cette facture est déjà payée',
                'invoice' => $invoice,
            ], 400);
        }

        return response()->json($invoice);
    }

    public function payByToken(Request $request, $token)
    {
     
        $invoice = ClientInvoice::where('payment_token', $token)
            ->with('client')
            ->first();

        if (!$invoice) {
            return response()->json([
                'message' => 'Facture introuvable'
            ], 404);
        }

        if ($invoice->status === 'paid') {
            return response()->json([
                'message' => 'Cette facture est déjà payée'
            ], 400);
        }

        $request->validate([
            'method' => 'required|in:cash,card,transfer,paypal,other',
        ]);

        $payment = ClientPayment::create([
            'company_id'        => $invoice->company_id,
            'client_invoice_id' => $invoice->id,
            'amount'            => $invoice->total,
            'method'            => $request->method,
            'status'            => 'success',
        ]);

        $invoice->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);
        try {
            Notification::create([
                'company_id' => $invoice->company_id,
                'type'       => 'payment_received',
                'title'      => '💰 Paiement reçu',
                'message'    => ($invoice->client->first_name ?? 'Client')
                                . ' a payé '
                                . number_format($invoice->total, 0)
                                . ' DH pour '
                                . $invoice->invoice_number,
                'icon'       => '💰',
                'color'      => 'green',
                'data'       => ['invoice_id' => $invoice->id],
            ]);

            \Log::info('✅ Notification créée: payment_received');

        } catch (\Exception $e) {
            \Log::error('❌ Erreur notif: ' . $e->getMessage());
        }

        try {
            if ($invoice->client && $invoice->client->email) {
                \Mail::to($invoice->client->email)->send(
                    new \App\Mail\PaymentConfirmed($payment, $invoice, $invoice->client)
                );

                \Log::info('✅ Email paiement envoyé à ' . $invoice->client->email);
            }
        } catch (\Exception $e) {
            \Log::error('❌ Erreur email paiement: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Paiement effectué avec succès',
            'payment' => $payment,
            'invoice' => $invoice->fresh(),
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'client_invoice_id' => 'required|exists:client_invoices,id',
            'amount'            => 'required|numeric|min:0',
            'method'            => 'required|string',
            'status'            => 'nullable|string',
        ]);

        $invoice = ClientInvoice::where('id', $request->client_invoice_id)
            ->where('company_id', $request->user()->company_id)
            ->firstOrFail();

        $payment = ClientPayment::create([
            'company_id'        => $request->user()->company_id,
            'client_invoice_id' => $request->client_invoice_id,
            'amount'            => $request->amount,
            'method'            => $request->method,
            'status'            => $request->status ?? 'success',
        ]);

        $invoice->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);

        try {
            Notification::create([
                'company_id' => $request->user()->company_id,
                'type'       => 'payment_recorded',
                'title'      => '💰 Paiement enregistré',
                'message'    => number_format($request->amount, 0) . ' DH reçu',
                'icon'       => '💰',
                'color'      => 'green',
                'data'       => ['invoice_id' => $invoice->id, 'payment_id' => $payment->id],
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur notif: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Paiement enregistré',
            'payment' => $payment,
        ], 201);
    }


    
    public function destroy(Request $request, $id)
    {
        $payment = ClientPayment::where('company_id', $request->user()->company_id)
            ->findOrFail($id);

        $payment->delete();

        return response()->json([
            'message' => 'Paiement supprimé'
        ]);
    }
}