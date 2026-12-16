<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientSubscription;
use App\Models\ClientInvoice;
use App\Models\ClientPayment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    
    public function clients(Request $request)
    {
        $companyId = $request->user()->company_id;
        $format    = $request->format ?? 'csv';

        $clients = Client::where('company_id', $companyId)
            ->latest()
            ->get();

        if ($format === 'csv') {
            return $this->exportCsv(
                'clients',
                ['Nom', 'Prénom', 'Email', 'Téléphone', 'CIN', 'Ville', 'Date création'],
                $clients->map(function ($c) {
                    return [
                        $c->last_name,
                        $c->first_name,
                        $c->email ?? '—',
                        $c->phone ?? '—',
                        $c->cin ?? '—',
                        $c->city ?? '—',
                        $c->created_at?->format('d/m/Y'),
                    ];
                })
            );
        }

        $pdf = Pdf::loadView('exports.clients', [
            'clients' => $clients,
            'company' => $request->user()->company,
            'date'    => now()->format('d/m/Y H:i'),
        ]);

        return $pdf->download('clients-' . now()->format('Y-m-d') . '.pdf');
    }


   
   public function subscriptions(Request $request)
{
    $companyId = $request->user()->company_id;
    $format    = $request->format ?? 'csv';

    $subscriptions = ClientSubscription::with('client')
        ->where('company_id', $companyId)
        ->latest()
        ->get();

    if ($format === 'csv') {
        return $this->exportCsv(
            'abonnements',
            ['Client', 'Type', 'Montant', 'Cycle', 'Début', 'Fin', 'Statut'],
            $subscriptions->map(function ($s) {
                return [
                    $s->client ? $s->client->first_name . ' ' . $s->client->last_name : '—',
                    $s->name ?? '—',
                    ($s->amount ?? 0) . ' DH',
                    $s->billing_cycle ?? '—',
                    $s->start_date ? $s->start_date->format('d/m/Y') : '—',   // ✅ Null check
                    $s->end_date ? $s->end_date->format('d/m/Y') : '—',       // ✅ Null check
                    $s->status ?? '—',
                ];
            })
        );
    }

    $pdf = Pdf::loadView('exports.subscriptions', [
        'subscriptions' => $subscriptions,
        'company'       => $request->user()->company,
        'date'          => now()->format('d/m/Y H:i'),
    ]);

    return $pdf->download('abonnements-' . now()->format('Y-m-d') . '.pdf');
}


    public function invoices(Request $request)
    {
        $companyId = $request->user()->company_id;
        $format    = $request->format ?? 'csv';

        $invoices = ClientInvoice::with('client')
            ->where('company_id', $companyId)
            ->latest()
            ->get();

        if ($format === 'csv') {
            return $this->exportCsv(
                'factures',
                ['N° Facture', 'Client', 'Montant', 'Émission', 'Échéance', 'Statut'],
                $invoices->map(function ($i) {
                    return [
                        $i->invoice_number,
                        $i->client ? $i->client->first_name . ' ' . $i->client->last_name : '—',
                        $i->total . ' DH',
                        $i->issue_date?->format('d/m/Y'),
                        $i->due_date?->format('d/m/Y'),
                        $i->status,
                    ];
                })
            );
        }

        $pdf = Pdf::loadView('exports.invoices', [
            'invoices' => $invoices,
            'company'  => $request->user()->company,
            'date'     => now()->format('d/m/Y H:i'),
        ]);

        return $pdf->download('factures-' . now()->format('Y-m-d') . '.pdf');
    }

    public function payments(Request $request)
    {
        $companyId = $request->user()->company_id;
        $format    = $request->format ?? 'csv';

        $payments = ClientPayment::with(['invoice.client'])
            ->where('company_id', $companyId)
            ->latest()
            ->get();

        if ($format === 'csv') {
            return $this->exportCsv(
                'paiements',
                ['Client', 'Facture', 'Montant', 'Méthode', 'Statut', 'Date'],
                $payments->map(function ($p) {
                    $client = $p->invoice?->client;
                    return [
                        $client ? $client->first_name . ' ' . $client->last_name : '—',
                        $p->invoice?->invoice_number ?? '—',
                        $p->amount . ' DH',
                        $p->method,
                        $p->status,
                        $p->created_at?->format('d/m/Y H:i'),
                    ];
                })
            );
        }

        $pdf = Pdf::loadView('exports.payments', [
            'payments' => $payments,
            'company'  => $request->user()->company,
            'date'     => now()->format('d/m/Y H:i'),
        ]);

        return $pdf->download('paiements-' . now()->format('Y-m-d') . '.pdf');
    }

    
    private function exportCsv($filename, $headers, $rows)
    {
        $fullFilename = $filename . '-' . now()->format('Y-m-d') . '.csv';

        $callback = function () use ($headers, $rows) {
            $file = fopen('php://output', 'w');

       
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            
            fputcsv($file, $headers, ';');

     
            foreach ($rows as $row) {
                fputcsv($file, $row, ';');
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $fullFilename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}