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
            $table->string('article_type')->nullable()->after('content'); // 'custom', 'blog'
            $table->foreignId('article_blog_id')->nullable()->after('article_type')->constrained('blog_posts')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_lessons', function (Blueprint $table) {
            $table->dropForeign(['article_blog_id']);
            $table->dropColumn(['article_type', 'article_blog_id']);
        });
    }
};
