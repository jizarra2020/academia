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
        Schema::table('course_user', function (Blueprint $table) {
            $table->integer('progress')->default(0)->after('course_id');
            $table->timestamp('completed_at')->nullable()->after('progress');
            $table->timestamp('last_accessed_at')->nullable()->after('completed_at');
            $table->foreignId('last_lesson_id')->nullable()->after('last_accessed_at')->constrained('course_lessons')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_user', function (Blueprint $table) {
            $table->dropForeign(['last_lesson_id']);
            $table->dropColumn(['progress', 'completed_at', 'last_accessed_at', 'last_lesson_id']);
        });
    }
};
