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
        Schema::create('manual_payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('beneficiary')->nullable();
            $table->string('currency')->nullable();
            $table->string('commission_type')->default('none'); // none, fixed, percentage
            $table->decimal('commission_value', 8, 2)->default(0);
            $table->string('logo_path')->nullable();
            $table->string('qr_path')->nullable();
            $table->text('instructions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_payment_methods');
    }
};
