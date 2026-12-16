<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientSubscription;
use App\Models\Notification;
use App\Mail\WelcomeSubscriptionMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ClientController extends Controller
{
   
    public function index()
    {
        $clients = Client::where('company_id', auth()->user()->company_id)->get();

        return response()->json($clients);
    }


    public function store(Request $request)
    {
        $request->validate([
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'email'       => 'nullable|email',
            'phone'       => 'nullable|string',
            'cin'         => 'nullable|string',
            'birth_date'  => 'nullable|date',
            'address'     => 'nullable|string',
            'city'        => 'nullable|string',
            'postal_code' => 'nullable|string',
        ]);

        $client = Client::create([
            'company_id'  => auth()->user()->company_id,
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'cin'         => $request->cin,
            'birth_date'  => $request->birth_date,
            'address'     => $request->address,
            'city'        => $request->city,
            'postal_code' => $request->postal_code,
        ]);

        try {
            Notification::create([
                'company_id' => auth()->user()->company_id,
                'type'       => 'client_added',
                'title'      => '👤 Nouveau client',
                'message'    => $client->first_name . ' ' . $client->last_name
                                . ' a été ajouté',
                'icon'       => '👤',
                'color'      => 'blue',
                'data'       => ['client_id' => $client->id],
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur notif: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Client créé avec succès',
            'data'    => $client,
        ], 201);
    }


    
    public function storeWithSubscription(Request $request)
    {
        $request->validate([
          
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'required|string|max:255',
            'email'       => 'required|email',
            'phone'       => 'nullable|string',
            'cin'         => 'nullable|string',
            'birth_date'  => 'nullable|date',
            'address'     => 'nullable|string',
            'city'        => 'nullable|string',
            'postal_code' => 'nullable|string',

           
            'subscription_name'        => 'required|string',
            'subscription_description' => 'nullable|string',
            'amount'                   => 'required|numeric|min:0',
            'billing_cycle'            => 'required|in:monthly,yearly',
            'duration_days'            => 'required|integer|min:1',
        ]);

        $client = Client::create([
            'company_id'  => auth()->user()->company_id,
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'cin'         => $request->cin,
            'birth_date'  => $request->birth_date,
            'address'     => $request->address,
            'city'        => $request->city,
            'postal_code' => $request->postal_code,
        ]);

        $startDate = Carbon::now();
        $endDate   = Carbon::now()->addDays($request->duration_days);

        $subscription = ClientSubscription::create([
            'company_id'    => auth()->user()->company_id,
            'client_id'     => $client->id,
            'name'          => $request->subscription_name,
            'description'   => $request->subscription_description,
            'amount'        => $request->amount,
            'billing_cycle' => $request->billing_cycle,
            'start_date'    => $startDate,
            'end_date'      => $endDate,
            'status'        => 'active',
        ]);

   
        try {
            
            Notification::create([
                'company_id' => auth()->user()->company_id,
                'type'       => 'client_added',
                'title'      => '👤 Nouveau client',
                'message'    => $client->first_name . ' ' . $client->last_name
                                . ' a été ajouté',
                'icon'       => '👤',
                'color'      => 'blue',
                'data'       => ['client_id' => $client->id],
            ]);

            Notification::create([
                'company_id' => auth()->user()->company_id,
                'type'       => 'subscription_created',
                'title'      => '📅 Nouvel abonnement',
                'message'    => $client->first_name . ' a souscrit à "'
                                . $subscription->name . '" ('
                                . number_format($subscription->amount, 0) . ' DH)',
                'icon'       => '📅',
                'color'      => 'purple',
                'data'       => [
                    'client_id'       => $client->id,
                    'subscription_id' => $subscription->id,
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur notif: ' . $e->getMessage());
        }

        try {
            Mail::to($client->email)->send(
                new WelcomeSubscriptionMail($client, $subscription)
            );

            return response()->json([
                'message'      => '✅ Client créé et email envoyé avec succès',
                'client'       => $client,
                'subscription' => $subscription,
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Erreur envoi email: ' . $e->getMessage());

            return response()->json([
                'message'      => 'Client créé mais email non envoyé',
                'client'       => $client,
                'subscription' => $subscription,
                'email_error'  => $e->getMessage(),
            ], 201);
        }
    }


 
    public function show($id)
    {
        $client = Client::where('company_id', auth()->user()->company_id)
                        ->with('subscriptions')
                        ->findOrFail($id);

        return response()->json($client);
    }

    public function update(Request $request, $id)
    {
        $client = Client::where('company_id', auth()->user()->company_id)
                        ->findOrFail($id);

        $request->validate([
            'first_name'  => 'sometimes|required|string|max:255',
            'last_name'   => 'sometimes|required|string|max:255',
            'email'       => 'nullable|email',
            'phone'       => 'nullable|string',
            'cin'         => 'nullable|string',
            'birth_date'  => 'nullable|date',
            'address'     => 'nullable|string',
            'city'        => 'nullable|string',
            'postal_code' => 'nullable|string',
            'status'      => 'nullable|in:active,inactive',
        ]);

        $client->update($request->only([
            'first_name',
            'last_name',
            'email',
            'phone',
            'cin',
            'birth_date',
            'address',
            'city',
            'postal_code',
            'status',
        ]));
        try {
            Notification::create([
                'company_id' => auth()->user()->company_id,
                'type'       => 'client_updated',
                'title'      => '✏️ Client modifié',
                'message'    => $client->first_name . ' ' . $client->last_name
                                . ' a été modifié',
                'icon'       => '✏️',
                'color'      => 'orange',
                'data'       => ['client_id' => $client->id],
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur notif: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Client modifié avec succès',
            'data'    => $client,
        ]);
    }

    public function destroy($id)
    {
        $client = Client::where('company_id', auth()->user()->company_id)
                        ->findOrFail($id);

        $clientName = $client->first_name . ' ' . $client->last_name;
        $clientId   = $client->id;

        $client->delete();

        try {
            Notification::create([
                'company_id' => auth()->user()->company_id,
                'type'       => 'client_deleted',
                'title'      => '❌ Client supprimé',
                'message'    => $clientName . ' a été supprimé',
                'icon'       => '❌',
                'color'      => 'red',
                'data'       => ['client_id' => $clientId],
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur notif: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Client supprimé avec succès',
        ]);
    }
}