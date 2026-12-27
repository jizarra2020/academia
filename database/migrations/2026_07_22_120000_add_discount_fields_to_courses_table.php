<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('discount_type', 20)->nullable()->after('sale_price');
            $table->decimal('discount_value', 10, 2)->nullable()->after('discount_type');
            $table->dateTime('discount_ends_at')->nullable()->after('discount_value');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['discount_type', 'discount_value', 'discount_ends_at']);
        });
    }
};
