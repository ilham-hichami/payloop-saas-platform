<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Subscription extends Model
{
    use HasFactory;

    protected $table = 'subscriptions';

    /* =====================================================
       FILLABLE
    ===================================================== */
    protected $fillable = [
        'company_id',
        'plan_id',
        'pending_plan_id',
        'pending_plan_effective_at',
        'status',                          // active, expired, canceled
        'start_date',
        'end_date',
        'auto_renew',

        // ✅ Suivi des rappels
        'reminder_7_sent_at',
        'reminder_3_sent_at',
        'reminder_1_sent_at',
        'expired_notified_at',
    ];

    /* =====================================================
       CASTS
    ===================================================== */
    protected $casts = [
        'start_date'                => 'date',
        'end_date'                  => 'date',
        'pending_plan_effective_at' => 'datetime',
        'auto_renew'                => 'boolean',

        // ✅ Suivi des rappels
        'reminder_7_sent_at'        => 'datetime',
        'reminder_3_sent_at'        => 'datetime',
        'reminder_1_sent_at'        => 'datetime',
        'expired_notified_at'       => 'datetime',
    ];

    /* =====================================================
       RELATIONS
    ===================================================== */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function pendingPlan()
    {
        return $this->belongsTo(Plan::class, 'pending_plan_id');
    }

    /* =====================================================
       HELPERS
    ===================================================== */

    /**
     * ✅ Est-elle active ?
     */
    public function isActive(): bool
    {
        return $this->status === 'active'
            && ($this->end_date === null || $this->end_date->isFuture() || $this->end_date->isToday());
    }

    /**
     * ❌ Est-elle expirée ?
     */
    public function isExpired(): bool
    {
        return $this->end_date && $this->end_date->isPast();
    }

    /**
     * ⏰ Expire bientôt (≤ 7 jours)
     */
    public function isExpiringSoon(): bool
    {
        if (!$this->end_date) return false;

        return $this->end_date->isFuture()
            && now()->startOfDay()->diffInDays($this->end_date->startOfDay(), false) <= 7;
    }

    /**
     * 🔢 Jours restants
     */
    public function daysRemaining(): int
    {
        if (!$this->end_date) return 0;

        return max(0, (int) now()->startOfDay()->diffInDays($this->end_date->startOfDay(), false));
    }

    /**
     * 📊 Statut calculé (pour le frontend)
     */
    public function computedStatus(): string
    {
        if ($this->status === 'canceled') return 'canceled';
        if ($this->isExpired())            return 'expired';
        if ($this->isExpiringSoon())       return 'expiring_soon';
        return 'active';
    }
}