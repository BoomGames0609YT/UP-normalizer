<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CacheEntry extends Model
{
    protected $fillable = ['request_type', 'input_hash', 'normalized_output', 'expires_at'];
    
    protected $casts = [
        'normalized_output' => 'array',
        'expires_at' => 'datetime',
    ];
}
