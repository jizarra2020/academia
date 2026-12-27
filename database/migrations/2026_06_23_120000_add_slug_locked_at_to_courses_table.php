<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->timestamp('slug_locked_at')->nullable()->after('slug');
        });

        DB::table('courses')
            ->where('status', 'published')
            ->whereNull('slug_locked_at')
            ->update([
                'slug_locked_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('slug_locked_at');
        });
    }
};
