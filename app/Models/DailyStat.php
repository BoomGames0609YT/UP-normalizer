<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyStat extends Model
{
    protected $fillable = ['stat_date', 'total_requests', 'cache_hits', 'da_data_calls'];
    
    protected $casts = [
        'stat_date' => 'date',
    ];
}
