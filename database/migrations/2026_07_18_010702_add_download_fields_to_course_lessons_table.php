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
        Schema::table('course_lessons', function (Blueprint $table) {
            $table->string('download_type')->nullable()->after('resources'); // 'url', 'upload', 'library'
            $table->string('download_url')->nullable()->after('download_type');
            $table->foreignId('download_resource_id')->nullable()->after('download_url')->constrained('resources')->nullOnDelete();
            $table->string('download_mode')->nullable()->after('download_resource_id'); // 'enrollment', 'recommendation'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_lessons', function (Blueprint $table) {
            $table->dropForeign(['download_resource_id']);
            $table->dropColumn([
                'download_type',
                'download_url',
                'download_resource_id',
                'download_mode',
            ]);
        });
    }
};
