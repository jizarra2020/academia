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
        Schema::table('courses', function (Blueprint $table) {
            $table->string('thumbnail')->nullable()->after('image_path');
            $table->boolean('is_vip')->default(false)->after('status');
            $table->boolean('is_free')->default(false)->after('is_vip');
            $table->decimal('rating', 3, 2)->default(0)->after('is_free');
            $table->unsignedInteger('students_count')->default(0)->after('rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['thumbnail', 'is_vip', 'is_free', 'rating', 'students_count']);
        });
    }
};
