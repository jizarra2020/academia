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
        Schema::table('course_packages', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained('course_categories')->nullOnDelete();
            $table->string('subtitle')->nullable();
            $table->string('duration')->nullable();
            $table->string('level')->nullable();
            $table->string('language')->nullable();
            $table->json('requirements')->nullable();
            $table->json('learning_points')->nullable();
            $table->json('faqs')->nullable();
            $table->json('includes')->nullable();
            $table->string('pricing_type')->default('one-time'); // one-time, subscription
            $table->boolean('include_in_vip')->default(false);
            $table->decimal('subscription_monthly', 10, 2)->nullable();
            $table->decimal('subscription_quarterly', 10, 2)->nullable();
            $table->decimal('subscription_yearly', 10, 2)->nullable();
            $table->json('plans')->nullable();
            $table->boolean('is_free')->default(false);
            $table->boolean('is_vip')->default(false);
            $table->string('community_link')->nullable();
            $table->string('promo_video_url')->nullable();
            $table->string('promo_video_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_packages', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn([
                'category_id',
                'subtitle',
                'duration',
                'level',
                'language',
                'requirements',
                'learning_points',
                'faqs',
                'includes',
                'pricing_type',
                'include_in_vip',
                'subscription_monthly',
                'subscription_quarterly',
                'subscription_yearly',
                'plans',
                'is_free',
                'is_vip',
                'community_link',
                'promo_video_url',
                'promo_video_path',
            ]);
        });
    }
};
