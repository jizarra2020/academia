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
        // Resource Categories
        Schema::create('resource_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('parent_id')->nullable()->constrained('resource_categories')->onDelete('cascade');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // Resource Types
        Schema::create('resource_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->default('cube-outline'); // Ionicons name
            $table->timestamps();
        });

        // Resource Usages
        Schema::create('resource_usages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Resource Licenses
        Schema::create('resource_licenses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('reference_url')->nullable();
            $table->timestamps();
        });

        // Resources
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('resource_code')->unique()->nullable(); // e.g. R-4501
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Author (Admin or Partner)

            $table->foreignId('resource_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('resource_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('resource_usage_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('resource_license_id')->nullable()->constrained()->onDelete('set null');

            $table->decimal('price', 8, 2)->default(0);
            $table->string('status')->default('pending'); // active, pending, draft, rejected
            $table->string('image_path')->nullable();

            $table->timestamps();
        });

        // Resource Specifications (Definitions of extra fields for a Type)
        Schema::create('resource_specs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_type_id')->constrained()->onDelete('cascade');
            $table->string('label'); // e.g., "Version"
            $table->string('type'); // text, text_link, number, date, boolean, url
            $table->timestamps();
        });

        // Resource Spec Values (Values for specific resources)
        Schema::create('resource_spec_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resource_id')->constrained()->onDelete('cascade');
            $table->foreignId('resource_spec_id')->constrained()->onDelete('cascade');
            $table->text('value')->nullable();
            $table->string('url_value')->nullable(); // For 'text_link' type
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_spec_values');
        Schema::dropIfExists('resource_specs');
        Schema::dropIfExists('resources');
        Schema::dropIfExists('resource_licenses');
        Schema::dropIfExists('resource_usages');
        Schema::dropIfExists('resource_types');
        Schema::dropIfExists('resource_categories');
    }
};
