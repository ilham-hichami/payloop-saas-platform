<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientInvoice;
use Illuminate\Support\Str;

class ClientInvoiceController extends Controller
{
    public function index()
    {
        return ClientInvoice::where('company_id', auth()->user()->company_id)
            ->with(['client', 'subscription'])
            ->latest()
            ->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'client_subscription_id' => 'required|exists:client_subscriptions,id',
            'amount' => 'required|numeric',
            'tax' => 'nullable|numeric',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);

        $amount = $request->amount;
        $tax = $request->tax ?? 0;
        $total = $amount + $tax;

        $invoice = ClientInvoice::create([
            'company_id' => auth()->user()->company_id,
            'client_id' => $request->client_id,
            'client_subscription_id' => $request->client_subscription_id,
            'invoice_number' => 'INV-' . strtoupper(Str::random(6)),
            'amount' => $amount,
            'tax' => $tax,
            'total' => $total,
            'status' => 'pending',
            'issue_date' => now(),
            'due_date' => $request->due_date,
            'notes' => $request->notes,
        ]);

        return response()->json([
            'message' => 'Invoice créée avec succès',
            'invoice' => $invoice
        ]);
    }
    public function show($id)
    {
        $invoice = ClientInvoice::where('company_id', auth()->user()->company_id)
            ->with(['client', 'subscription'])
            ->findOrFail($id);

        return response()->json($invoice);
    }
    public function update(Request $request, $id)
    {
        $invoice = ClientInvoice::where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        $request->validate([
            'amount' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'status' => 'nullable|string',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);

        $invoice->update($request->only([
            'amount',
            'tax',
            'status',
            'due_date',
            'notes'
        ]));
        $invoice->total = ($invoice->amount ?? 0) + ($invoice->tax ?? 0);
        $invoice->save();

        return response()->json([
            'message' => 'Invoice mise à jour',
            'invoice' => $invoice
        ]);
    }
    public function markAsPaid($id)
    {
        $invoice = ClientInvoice::where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);

        return response()->json([
            'message' => 'Paiement effectué',
            'invoice' => $invoice
        ]);
    }
    public function destroy($id)
    {
        $invoice = ClientInvoice::where('company_id', auth()->user()->company_id)
            ->findOrFail($id);

        $invoice->delete();

        return response()->json([
            'message' => 'Invoice supprimée'
        ]);
    }
public function showByToken($token)
{
    $invoice = ClientInvoice::where('payment_token', $token)
        ->with('client')
        ->first();

    if (!$invoice) {
        return response()->json(['message' => 'Facture introuvable'], 404);
    }

    if ($invoice->status === 'paid') {
        return response()->json(['message' => 'Cette facture est déjà payée'], 400);
    }

    return response()->json($invoice);
}
public function payByToken(Request $request, $token)
{
    $invoice = ClientInvoice::where('payment_token', $token)->first();

    if (!$invoice) {
        return response()->json(['message' => 'Facture introuvable'], 404);
    }

    if ($invoice->status === 'paid') {
        return response()->json(['message' => 'Déjà payée'], 400);
    }

    $request->validate([
        'card.name'   => 'required|string',
        'card.number' => 'required|string',
        'card.expiry' => 'required|string',
        'card.cvv'    => 'required|string',
    ]);
    
    $invoice->update([
        'status'  => 'paid',
        'paid_at' => now(),
    ]);
    try {
        if ($invoice->client && $invoice->client->email) {
            \Mail::to($invoice->client->email)->send(
                new \App\Mail\PaymentConfirmed($invoice, $invoice->client)
            );
        }
    } catch (\Exception $e) {
        \Log::error('Email confirmation: ' . $e->getMessage());
    }

    return response()->json([
        'message' => 'Paiement effectué avec succès',
        'invoice' => $invoice,
    ]);
}
}