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
        Schema::table('users', function (Blueprint $table) {
            // Patrocinador (quien refirió al usuario)
            $table->unsignedBigInteger('sponsor_id')->nullable()->after('affiliate_request_socials');
            $table->foreign('sponsor_id')->references('id')->on('users')->onDelete('set null');

            // Código de referido único del usuario
            $table->string('referral_code', 12)->unique()->nullable()->after('sponsor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sponsor_id']);
            $table->dropColumn(['sponsor_id', 'referral_code']);
        });
    }
};
