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
        Schema::create('prompt_accesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('prompt_id')->constrained()->onDelete('cascade');
            $table->enum('action', ['view', 'copy'])->default('view');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            // Índice para consultas de conteo diario
            $table->index(['user_id', 'action', 'created_at']);
            $table->index(['user_id', 'prompt_id', 'action']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prompt_accesses');
    }
};
