<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('websites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // User Input
            $table->string('business_name');
            $table->string('business_type');
            $table->text('description');
            
            // Generated Content
            $table->string('website_title')->nullable();
            $table->string('tagline')->nullable();
            $table->longText('about_section')->nullable();
            $table->json('services')->nullable(); // Array of services
            
            // Metadata
            $table->string('slug')->unique();
            $table->text('ai_prompt')->nullable(); // The prompt sent to NVIDIA NIM
            $table->json('ai_response')->nullable(); // Full AI response
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for fast queries
            $table->index('user_id');
            $table->index('created_at');
            $table->index('is_published');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('websites');
    }
};
