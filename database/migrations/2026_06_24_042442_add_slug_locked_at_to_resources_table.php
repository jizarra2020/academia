<?php

use App\Models\Resource;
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
        Schema::table('resources', function (Blueprint $table) {
            $table->timestamp('slug_locked_at')->nullable()->after('slug');
        });

        Resource::query()
            ->where('status', Resource::STATUS_ACTIVE)
            ->whereNull('slug_locked_at')
            ->update([
                'slug_locked_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            $table->dropColumn('slug_locked_at');
        });
    }
};
