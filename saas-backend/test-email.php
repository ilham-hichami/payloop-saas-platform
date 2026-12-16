<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Client;
use App\Models\ClientSubscription;
use App\Mail\WelcomeSubscriptionMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

echo "=========================================\n";
echo "TEST EMAIL PAYLOOP\n";
echo "=========================================\n\n";

// 1. Créer un client de test
echo "1. Creation du client...\n";

$client = Client::create([
    'company_id' => 2,
    'first_name' => 'ranim',
    'last_name' => 'elmossaoui',
    'email' => 'elmo.ranim@gmail.com',
    'phone' => '+212612345678',
    'cin' => 'AB123456',
    'birth_date' => '1990-05-15',
    'address' => '123 Rue Mohammed V',
    'city' => 'Casablanca',
    'postal_code' => '20000',
]);

echo "Client cree : {$client->id} - {$client->first_name} {$client->last_name}\n\n";

// 2. Créer un abonnement
echo "2. Creation de l'abonnement...\n";

$subscription = ClientSubscription::create([
    'company_id' => 2,
    'client_id' => $client->id,
    'name' => 'Premium',
    'description' => 'Acces complet a toutes les fonctionnalites',
    'amount' => 299.00,
    'billing_cycle' => 'monthly',
    'start_date' => Carbon::now(),
    'end_date' => Carbon::now()->addDays(30),
    'status' => 'active',
]);

echo "Abonnement cree : {$subscription->id} - {$subscription->name}\n\n";

// 3. Envoyer l'email
echo "3. Envoi de l'email a {$client->email}...\n";

try {
    Mail::to($client->email)->send(
        new WelcomeSubscriptionMail($client, $subscription)
    );

    echo "\n=========================================\n";
    echo "EMAIL ENVOYE AVEC SUCCES !\n";
    echo "=========================================\n\n";
    echo "Verifie la boite : {$client->email}\n";
    echo "(Verifie aussi les SPAMS)\n\n";
} catch (\Exception $e) {
    echo "\n=========================================\n";
    echo "ERREUR : " . $e->getMessage() . "\n";
    echo "=========================================\n\n";
    echo "Fichier : " . $e->getFile() . "\n";
    echo "Ligne : " . $e->getLine() . "\n";
}

echo "=========================================\n";