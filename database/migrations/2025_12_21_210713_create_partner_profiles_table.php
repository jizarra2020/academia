<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partner_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Professional Info
            $table->string('professional_title')->nullable();
            $table->string('banner_path')->nullable();

            // Contact & Socials
            $table->string('public_email')->nullable();
            $table->string('website')->nullable();
            $table->string('public_phone')->nullable();
            $table->json('social_links')->nullable(); // LinkedIn, Twitter, etc.

            // Rich Content
            $table->json('achievements')->nullable(); // Array of objects
            $table->json('experiences')->nullable(); // Array of objects
            $table->json('skills')->nullable(); // Array of strings

            // Configuration
            $table->boolean('is_public')->default(false);

            // Verification
            $table->enum('verification_status', ['unverified', 'pending', 'verified', 'rejected'])->default('unverified');
            $table->string('verification_doc_front')->nullable();
            $table->string('verification_doc_back')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_profiles');
    }
};
