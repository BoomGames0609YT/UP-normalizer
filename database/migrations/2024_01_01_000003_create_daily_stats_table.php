<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_stats', function (Blueprint $table) {
            $table->id();
            $table->date('stat_date');
            $table->integer('total_requests')->default(0);
            $table->integer('cache_hits')->default(0);
            $table->integer('da_data_calls')->default(0);
            $table->timestamps();
            
            $table->unique('stat_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_stats');
    }
};
