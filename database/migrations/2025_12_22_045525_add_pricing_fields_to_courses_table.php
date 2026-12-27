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
        Schema::table('courses', function (Blueprint $table) {
            // VIP inclusion toggle
            $table->boolean('include_in_vip')->default(false)->after('pricing_type');

            // Subscription pricing fields
            $table->decimal('subscription_monthly', 8, 2)->nullable()->after('include_in_vip');
            $table->decimal('subscription_quarterly', 8, 2)->nullable()->after('subscription_monthly');
            $table->decimal('subscription_yearly', 8, 2)->nullable()->after('subscription_quarterly');

            // Plans JSON for tiered access (stores array of {name, price, is_main})
            $table->json('plans')->nullable()->after('subscription_yearly');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'include_in_vip',
                'subscription_monthly',
                'subscription_quarterly',
                'subscription_yearly',
                'plans',
            ]);
        });
    }
};
