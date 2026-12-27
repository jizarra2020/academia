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
        Schema::table('resource_specs', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('type');           // Ion icon name like "briefcase-outline"
            $table->boolean('is_link_button')->default(false)->after('icon'); // Mark as link button for display
            $table->integer('sort_order')->default(0)->after('is_link_button'); // For ordering specs
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resource_specs', function (Blueprint $table) {
            $table->dropColumn(['icon', 'is_link_button', 'sort_order']);
        });
    }
};
