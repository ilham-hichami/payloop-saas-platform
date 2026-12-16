<?php

namespace App\Mail;

use App\Models\ClientInvoice;
use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ClientInvoiceCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $invoice;
    public $client;
    public $paymentUrl;

    public function __construct(ClientInvoice $invoice, Client $client)
    {
        $this->invoice    = $invoice;
        $this->client     = $client;
        $this->paymentUrl = config('app.frontend_url') . '/pay/' . $invoice->payment_token;
    }

    public function build()
    {
        return $this->subject('Votre facture ' . $this->invoice->invoice_number)
                    ->view('emails.client-invoice-created');
    }
}