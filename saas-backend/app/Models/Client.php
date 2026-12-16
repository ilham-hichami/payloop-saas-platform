<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'company_id',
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
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(ClientSubscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(ClientSubscription::class)
                    ->where('status', 'active')
                    ->latest();
    }
    public function payments()
{
    return $this->hasManyThrough(
        ClientPayment::class,
        ClientInvoice::class,
        'client_id',        
        'client_invoice_id',
        'id',             
        'id'              
    );
}
}