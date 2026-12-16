<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Plan;
use App\Models\Company;
use App\Models\User;

class Invoice extends Model
{
    use HasFactory;

    public const STATUS_PENDING   = 'pending';
    public const STATUS_PAID      = 'paid';
    public const STATUS_FAILED    = 'failed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id',           
        'company_id',
        'plan_id',
        'amount',
        'currency',          
        'status',
        'method',            
        'transaction_id',    
        'paid_at',           
        'due_date',
    ];

    protected $attributes = [
        'status'   => self::STATUS_PENDING,
        'currency' => 'MAD',            
    ];

    protected $casts = [
        'amount'   => 'decimal:2',
        'due_date' => 'date',
        'paid_at'  => 'datetime',      
    ];

    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    
    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    
    public function markAsPaid(string $method, ?string $transactionId = null): void
    {
        $this->update([
            'status'         => self::STATUS_PAID,
            'method'         => $method,
            'transaction_id' => $transactionId,
            'paid_at'        => now(),
        ]);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }
}