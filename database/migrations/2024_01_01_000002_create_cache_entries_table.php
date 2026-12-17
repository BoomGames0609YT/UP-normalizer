<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cache_entries', function (Blueprint $table) {
            $table->id();
            $table->string('request_type');
            $table->string('input_hash');
            $table->json('normalized_output');
            $table->timestamp('expires_at');
            $table->timestamps();
            
            $table->unique(['request_type', 'input_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cache_entries');
    }
};
