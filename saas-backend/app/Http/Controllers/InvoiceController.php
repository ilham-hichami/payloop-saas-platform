<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Plan;

class InvoiceController extends Controller
{
    
    public function index(Request $request)
    {
        $invoices = Invoice::where('company_id', $request->user()->company_id)
            ->with(['plan', 'company'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'invoices' => $invoices
        ]);
    }

   
    public function show(Request $request, $id)
    {
        $invoice = Invoice::where('id', $id)
            ->where('company_id', $request->user()->company_id)
            ->with(['plan', 'company'])
            ->first();

        if (!$invoice) {
            return response()->json([
                'message' => 'Facture introuvable.'
            ], 404);
        }

        return response()->json([
            'invoice' => $invoice
        ]);
    }

   
    public function store(Request $request)
    {
        
        $request->validate([
            'plan_id' => 'required|exists:plans,id'
        ]);

      
        $plan = Plan::findOrFail($request->plan_id);

        
        $invoice = Invoice::create([
            'company_id' => $request->user()->company_id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,  
            'status' => 'pending'
        ]);

        return response()->json([
            'message' => 'Invoice created successfully',
            'invoice' => $invoice->load('plan')
        ], 201);
    }
}