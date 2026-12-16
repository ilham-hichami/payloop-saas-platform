<?php

namespace App\Mail;

use App\Models\ClientPayment;
use App\Models\ClientInvoice;
use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public $payment;
    public $invoice;
    public $client;

    public function __construct(ClientPayment $payment, ClientInvoice $invoice, Client $client)
    {
        $this->payment = $payment;
        $this->invoice = $invoice;
        $this->client  = $client;
    }

    public function build()
    {
        return $this->subject('✅ Paiement confirmé - ' . $this->invoice->invoice_number)
                    ->view('emails.payment-confirmed');
    }
}