<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generation_limits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->unique();
            
            // Rate limiting (5 generations per day)
            $table->integer('daily_limit')->default(5);
            $table->integer('generations_today')->default(0);
            $table->date('limit_reset_date');
            
            // Tracking
            $table->timestamp('last_generation_at')->nullable();
            $table->json('generation_history')->nullable(); // Array of timestamps for rate limiting
            
            $table->timestamps();
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generation_limits');
    }
};
