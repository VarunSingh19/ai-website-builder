<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prompt_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('website_id')->nullable()->constrained()->onDelete('set null');
            
            // Request & Response
            $table->text('prompt');
            $table->json('request_payload')->nullable();
            $table->json('response_data');
            $table->string('status')->default('success'); // success, failed, error
            $table->text('error_message')->nullable();
            
            // API Details
            $table->integer('response_time_ms')->nullable(); // Time taken in milliseconds
            $table->string('model_used')->nullable();
            $table->json('tokens_used')->nullable(); // For future token counting
            
            // Metadata
            $table->timestamps();
            $table->index('user_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prompt_histories');
    }
};
