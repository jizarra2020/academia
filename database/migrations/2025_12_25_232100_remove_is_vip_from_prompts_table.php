<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Removes is_vip column from prompts table.
     * VIP access is now determined by plan type, not by prompt flag.
     */
    public function up(): void
    {
        Schema::table('prompts', function (Blueprint $table) {
            if (Schema::hasColumn('prompts', 'is_vip')) {
                $table->dropColumn('is_vip');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prompts', function (Blueprint $table) {
            if (! Schema::hasColumn('prompts', 'is_vip')) {
                $table->boolean('is_vip')->default(false)->after('status');
            }
        });
    }
};
