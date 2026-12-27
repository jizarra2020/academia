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
        // Create service_packages table for proper payment integration
        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->string('name'); // BÁSICO, ESTÁNDAR, PREMIUM
            $table->string('description')->nullable(); // Short description
            $table->decimal('price', 10, 2)->default(0); // Price in USD
            $table->unsignedInteger('delivery_days')->default(1); // Delivery time in days
            $table->string('revisions')->nullable(); // "1", "2", "Ilimitadas"
            $table->json('features')->nullable(); // Checkbox features: [{"name": "Diseño Responsive", "included": true}, ...]
            $table->unsignedInteger('sort_order')->default(0); // For ordering packages
            $table->boolean('is_featured')->default(false); // Highlight this package (e.g., "Most Popular")
            $table->timestamps();

            $table->index(['service_id', 'sort_order']);
        });

        // Remove the JSON packages column from services table
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('packages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore packages JSON column
        Schema::table('services', function (Blueprint $table) {
            $table->json('packages')->nullable()->after('includes');
        });

        // Drop service_packages table
        Schema::dropIfExists('service_packages');
    }
};
