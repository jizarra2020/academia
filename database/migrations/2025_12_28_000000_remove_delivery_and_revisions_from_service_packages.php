<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Remove delivery_days and revisions columns from service_packages.
     * These will now be handled as regular features for maximum flexibility.
     */
    public function up(): void
    {
        Schema::table('service_packages', function (Blueprint $table) {
            $table->dropColumn(['delivery_days', 'revisions']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_packages', function (Blueprint $table) {
            $table->unsignedInteger('delivery_days')->default(1)->after('price');
            $table->string('revisions')->nullable()->after('delivery_days');
        });
    }
};
