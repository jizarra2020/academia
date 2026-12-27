<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('affiliate_status')->nullable()->default('none'); // none, pending, active, rejected
            $table->foreignId('affiliate_level_id')->nullable()->constrained('affiliate_levels')->nullOnDelete();

            // Optional: fields for request details if not storing in separate table
            $table->text('affiliate_request_strategy')->nullable();
            $table->text('affiliate_request_socials')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['affiliate_level_id']);
            $table->dropColumn(['affiliate_status', 'affiliate_level_id', 'affiliate_request_strategy', 'affiliate_request_socials']);
        });
    }
};
