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
            $table->string('access_origin', 30)->nullable()->after('purchased_plan_index');
            $table->foreignId('granted_by')->nullable()->after('access_origin')->constrained('users')->nullOnDelete();
            $table->timestamp('manual_granted_at')->nullable()->after('granted_by');

            $table->index(['course_id', 'access_origin'], 'course_user_course_access_origin_index');
            $table->index(['user_id', 'access_origin'], 'course_user_user_access_origin_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_user', function (Blueprint $table) {
            $table->dropIndex('course_user_course_access_origin_index');
            $table->dropIndex('course_user_user_access_origin_index');
            $table->dropForeign(['granted_by']);
            $table->dropColumn(['access_origin', 'granted_by', 'manual_granted_at']);
        });
    }
};
