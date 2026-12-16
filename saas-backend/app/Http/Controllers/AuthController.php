<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\Invoice;
use Carbon\Carbon;

class AuthController extends Controller
{
    
    public function register(Request $request)
{
    $request->validate([
        'company_name' => 'required|string',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'plan_id' => 'required|exists:plans,id'
    ]);

    
    $company = Company::create([
        'name' => $request->company_name,
        'email' => $request->email,
    ]);

   
    $user = User::create([
        'name' => $request->company_name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'company_id' => $company->id,
        'role' => 'admin'
    ]);

    
    $plan = \App\Models\Plan::findOrFail($request->plan_id);

    $start = now();
    $end = now()->addDays($plan->duration_days);

    $subscription = \App\Models\Subscription::create([
        'company_id' => $company->id,
        'plan_id' => $plan->id,
        'start_date' => $start,
        'end_date' => $end,
        'status' => 'active'
    ]);

    
    $invoice = \App\Models\Invoice::create([
        'company_id' => $company->id,
        'amount' => $plan->price,
        'status' => 'pending',
        'plan_id' => $plan->id,
        'due_date' => now()->addDays(7)
    ]);

    
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'company' => $company,
        'subscription' => $subscription,
        'invoice' => $invoice,
        'token' => $token
    ]);
}
   
     public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Invalid credentials'
        ], 401);
    }

    
    $user->tokens()->delete();

    
    $token = $user->createToken('payloop-token')->plainTextToken;


    $company = Company::find($user->company_id);

    
    $subscription = Subscription::where('company_id', $company->id)
        ->where('status', 'active')
        ->latest()
        ->first();

    
    $plan = null;

    if ($subscription) {
        $plan = Plan::find($subscription->plan_id);
    }

    return response()->json([
        'message' => 'Login successful',

        'user' => $user,

        'company' => $company,

        'subscription' => $subscription,

        'plan' => $plan,

        'token' => $token
    ]);
}

  
   public function me(Request $request)
{
    $user = $request->user();

    
    $company = Company::find($user->company_id);

   
    $subscription = Subscription::where('company_id', $company->id)
        ->where('status', 'active')
        ->latest()
        ->first();

    
    $plan = null;

    if ($subscription) {
        $plan = Plan::find($subscription->plan_id);
    }

    return response()->json([
        'user'         => $user,
        'company'      => $company,
        'subscription' => $subscription,
        'plan'         => $plan,
    ]);
}
    

    
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}