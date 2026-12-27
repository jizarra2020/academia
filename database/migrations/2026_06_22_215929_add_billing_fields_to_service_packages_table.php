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
        Schema::table('service_packages', function (Blueprint $table) {
            $table->string('billing_type')->default('one_time')->after('price');
            $table->string('billing_interval_unit')->nullable()->after('billing_type');
            $table->unsignedInteger('billing_interval_count')->nullable()->after('billing_interval_unit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_packages', function (Blueprint $table) {
            $table->dropColumn([
                'billing_type',
                'billing_interval_unit',
                'billing_interval_count',
            ]);
        });
    }
};
