<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasUuids;

    protected $fillable = ['tenant_id', 'sku', 'name'];

    // Scope
    public function scopeSearch(Builder $query, $search)
    {
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }
    }
    
    // Relation
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function outletProducts(): HasMany
    {
        return $this->hasMany(OutletProduct::class);
    }

    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class);
    }
}
