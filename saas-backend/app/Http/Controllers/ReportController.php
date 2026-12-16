<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientSubscription;
use App\Models\ClientInvoice;
use App\Models\ClientPayment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
 
    public function advanced(Request $request)
    {
        $companyId = $request->user()->company_id;
        $period    = $request->period ?? '30d';

      
        [$start, $end] = $this->getPeriodDates($period);

       
        $revenue = ClientPayment::where('company_id', $companyId)
            ->where('status', 'success')
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');

        $newClients = Client::where('company_id', $companyId)
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $totalPayments = ClientPayment::where('company_id', $companyId)
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $successfulPayments = ClientPayment::where('company_id', $companyId)
            ->where('status', 'success')
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $recoveryRate = $totalPayments > 0
            ? round(($successfulPayments / $totalPayments) * 100)
            : 0;

        $averageCart = $successfulPayments > 0
            ? round($revenue / $successfulPayments)
            : 0;

        $kpi = [
            'revenue'       => (float) $revenue,
            'newClients'    => $newClients,
            'recoveryRate'  => $recoveryRate,
            'averageCart'   => $averageCart,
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

      
        $methodsRaw = ClientPayment::where('company_id', $companyId)
            ->where('status', 'success')
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('method, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('method')
            ->get();

        $methods = [
            'labels' => [],
            'data'   => [],
        ];

        foreach ($methodsRaw as $m) {
            $methods['labels'][] = $this->methodLabel($m->method);
            $methods['data'][]   = (float) $m->total;
        }

        $topClients = Client::where('company_id', $companyId)
            ->withSum(['payments' => function ($q) {
                $q->where('status', 'success');
            }], 'amount')
            ->orderByDesc('payments_sum_amount')
            ->take(5)
            ->get()
            ->map(function ($client) {
                return [
                    'id'      => $client->id,
                    'name'    => $client->first_name . ' ' . $client->last_name,
                    'total'   => (float) ($client->payments_sum_amount ?? 0),
                ];
            });

        $lateClients = ClientInvoice::with('client')
            ->where('company_id', $companyId)
            ->where('status', 'late')
            ->orWhere(function ($q) use ($companyId) {
                $q->where('company_id', $companyId)
                  ->where('status', 'pending')
                  ->where('due_date', '<', now());
            })
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($invoice) {
                $daysLate = $invoice->due_date
                    ? now()->diffInDays($invoice->due_date)
                    : 0;

                return [
                    'id'          => $invoice->id,
                    'client'      => $invoice->client->first_name . ' ' . $invoice->client->last_name,
                    'invoice'     => $invoice->invoice_number,
                    'amount'      => (float) $invoice->total,
                    'days_late'   => $daysLate,
                    'due_date'    => $invoice->due_date?->format('d/m/Y'),
                ];
            });

       
        $subscriptions = ClientSubscription::where('company_id', $companyId)
            ->selectRaw('name, COUNT(*) as clients_count, SUM(amount) as total_revenue')
            ->groupBy('name')
            ->orderByDesc('total_revenue')
            ->get()
            ->map(function ($sub) {
                return [
                    'name'     => $sub->name,
                    'clients'  => $sub->clients_count,
                    'revenue'  => (float) $sub->total_revenue,
                ];
            });

        return response()->json([
            'period' => [
                'start' => $start->format('Y-m-d'),
                'end'   => $end->format('Y-m-d'),
            ],
            'kpi'           => $kpi,
            'revenue'       => [
                'labels' => $revenueLabels,
                'data'   => $revenueData,
            ],
            'methods'       => $methods,
            'topClients'    => $topClients,
            'lateClients'   => $lateClients,
            'subscriptions' => $subscriptions,
        ]);
    }

    private function getPeriodDates($period)
    {
        $end = now();

        switch ($period) {
            case 'today':
                $start = now()->startOfDay();
                break;
            case '7d':
                $start = now()->subDays(7);
                break;
            case '30d':
                $start = now()->subDays(30);
                break;
            case '3m':
                $start = now()->subMonths(3);
                break;
            case '12m':
                $start = now()->subMonths(12);
                break;
            default:
                $start = now()->subDays(30);
        }

        return [$start, $end];
    }

    private function methodLabel($method)
    {
        return [
            'cash'     => '💵 Espèces',
            'card'     => '💳 Carte',
            'transfer' => '🏦 Virement',
            'paypal'   => '🅿️ PayPal',
            'other'    => '❓ Autre',
        ][$method] ?? $method;
    }
}