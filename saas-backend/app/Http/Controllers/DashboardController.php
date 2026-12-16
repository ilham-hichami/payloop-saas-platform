<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientSubscription;
use App\Models\ClientInvoice;
use App\Models\ClientPayment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    
    public function stats(Request $request)
    {
        $companyId = $request->user()->company_id;

        
        $stats = [
            'clients' => Client::where('company_id', $companyId)->count(),

            'subscriptions' => ClientSubscription::where('company_id', $companyId)
                                    ->where('status', 'active')
                                    ->count(),

            'collected' => (float) ClientPayment::where('company_id', $companyId)
                                    ->where('status', 'success')
                                    ->sum('amount'),

            'unpaid' => (float) ClientInvoice::where('company_id', $companyId)
                                    ->where('status', 'pending')
                                    ->sum('total'),

            'unpaidInvoices' => ClientInvoice::where('company_id', $companyId)
                                    ->where('status', 'pending')
                                    ->count(),
        ];

      
        $invoiceStats = [
            'paid'      => ClientInvoice::where('company_id', $companyId)->where('status', 'paid')->count(),
            'pending'   => ClientInvoice::where('company_id', $companyId)->where('status', 'pending')->count(),
            'late'      => ClientInvoice::where('company_id', $companyId)->where('status', 'late')->count(),
            'cancelled' => ClientInvoice::where('company_id', $companyId)->where('status', 'cancelled')->count(),
        ];

       
        $revenueLabels = [];
        $revenueData   = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenueLabels[] = $date->translatedFormat('M');

            $sum = ClientPayment::where('company_id', $companyId)
                ->where('status', 'success')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount');

            $revenueData[] = (float) $sum;
        }

       
        $clientsLabels = [];
        $clientsData   = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $clientsLabels[] = $date->translatedFormat('M');

            $count = Client::where('company_id', $companyId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $clientsData[] = $count;
        }

       
        $recentInvoices = ClientInvoice::with('client')
            ->where('company_id', $companyId)
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($inv) {
                return [
                    'id'          => $inv->id,
                    'number'      => $inv->invoice_number,
                    'client'      => $inv->client
                        ? $inv->client->first_name . ' ' . $inv->client->last_name
                        : 'N/A',
                    'date'        => $inv->issue_date?->format('d/m/Y'),
                    'amount'      => (float) $inv->total,
                    'status'      => $inv->status,
                    'statusClass' => $inv->status,
                ];
            });

        
        return response()->json([
            'stats'        => $stats,
            'invoiceStats' => $invoiceStats,
            'revenue' => [
                'labels' => $revenueLabels,
                'data'   => $revenueData,
            ],
            'clientsPerMonth' => [
                'labels' => $clientsLabels,
                'data'   => $clientsData,
            ],
            'recentInvoices' => $recentInvoices,
        ]);
    }
}