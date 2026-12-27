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
        Schema::create('course_email_campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject');
            $table->text('content');
            $table->enum('recipient_type', ['all', 'specific'])->default('all');
            $table->json('recipient_ids')->nullable(); // Array de IDs cuando es específico
            $table->integer('recipients_count')->default(0);
            $table->timestamp('sent_at');
            $table->timestamps();

            $table->index(['course_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_email_campaigns');
    }
};
