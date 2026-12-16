<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Client;
use App\Models\Plan;
use App\Models\Subscription;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'ice',
        'logo',
        'plan_id',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

   
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

   
    public function subscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active');
    }

   
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

  
    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->latest();
    }
}