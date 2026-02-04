<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    use HasUuids;
    
    protected $fillable = ['tenant_id', 'name', 'address', 'phone'];
}
