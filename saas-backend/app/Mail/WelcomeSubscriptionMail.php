<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Client;
use App\Models\ClientSubscription;

class WelcomeSubscriptionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $client;
    public $subscription;

    public function __construct(Client $client, ClientSubscription $subscription)
    {
        $this->client = $client;
        $this->subscription = $subscription;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🎉 Bienvenue - Confirmation de votre abonnement',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome-subscription',
        );
    }
}