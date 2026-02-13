<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    use HasUuids;

    protected $fillable = [
        'tenant_id',
        'plan',
        'started_at',
        'expired_at',
        'status'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    // Helper
    public function isUsable(): bool
    {
        return \in_array($this->status, ['trial', 'active'])
            && $this->expired_at->isFuture();
    }

    public function isPro(): bool
    {
        return $this->isUsable() && $this->plan == 'pro';
    }

    public function isBasic(): bool
    {
        return $this->isUsable() && $this->plan == 'basic';
    }

    public function isTrial(): bool
    {
        return $this->isUsable() && $this->status == 'trial';
    }

    public function isExpired(): bool
    {
        return $this->expired_at->isPast()
            || $this->status == 'expired';
    }

    // Relation
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
