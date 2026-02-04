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

    // Relation
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
