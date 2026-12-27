<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('related_course_id')
                ->nullable()
                ->after('category_id')
                ->constrained('courses')
                ->nullOnDelete();
            $table->timestamp('slug_locked_at')->nullable()->after('slug');
        });

        DB::table('services')
            ->where('status', 'public')
            ->whereNull('slug_locked_at')
            ->update([
                'slug_locked_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropConstrainedForeignId('related_course_id');
            $table->dropColumn('slug_locked_at');
        });
    }
};
