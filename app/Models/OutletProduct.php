<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutletProduct extends Model
{
    use HasUuids;

    protected $fillable = [
        'outlet_id',
        'product_id',
        'price',
        'stock',
        'is_available',
        'is_favorite',
    ];

    // Relation
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }
}
