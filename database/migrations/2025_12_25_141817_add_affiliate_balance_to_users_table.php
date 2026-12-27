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
            // Balance de comisiones de afiliado (saldo disponible para retiro)
            $table->decimal('affiliate_balance', 10, 2)->default(0)->after('sponsor_id');

            // Balance total de ganancias (seller_earnings acumuladas)
            $table->decimal('seller_balance', 10, 2)->default(0)->after('affiliate_balance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['affiliate_balance', 'seller_balance']);
        });
    }
};
