<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Removes is_vip column from resources table.
     * VIP access is now determined by plan type, not by resource flag.
     */
    public function up(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            if (Schema::hasColumn('resources', 'is_vip')) {
                $table->dropColumn('is_vip');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            if (! Schema::hasColumn('resources', 'is_vip')) {
                $table->boolean('is_vip')->default(false)->after('status');
            }
        });
    }
};
