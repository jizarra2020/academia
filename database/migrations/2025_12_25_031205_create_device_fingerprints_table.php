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
        Schema::create('device_fingerprints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('fingerprint_hash', 64)->index(); // Hash del fingerprint
            $table->string('ip_address', 45)->index();
            $table->text('user_agent')->nullable();
            $table->string('screen_resolution')->nullable();
            $table->string('timezone')->nullable();
            $table->string('language')->nullable();
            $table->string('platform')->nullable();
            $table->json('canvas_hash')->nullable(); // Canvas fingerprint
            $table->json('webgl_hash')->nullable(); // WebGL fingerprint
            $table->json('audio_hash')->nullable(); // Audio fingerprint
            $table->json('fonts_hash')->nullable(); // Installed fonts
            $table->boolean('is_registration')->default(false); // True si fue capturado en registro
            $table->timestamps();

            $table->index(['fingerprint_hash', 'ip_address']);
        });

        // Tabla para bloquear IPs y fingerprints
        Schema::create('blocked_devices', function (Blueprint $table) {
            $table->id();
            $table->string('fingerprint_hash', 64)->nullable()->index();
            $table->string('ip_address', 45)->nullable()->index();
            $table->string('reason')->nullable();
            $table->foreignId('blocked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('blocked_until')->nullable(); // null = permanente
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blocked_devices');
        Schema::dropIfExists('device_fingerprints');
    }
};
