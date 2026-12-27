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
            $table->string('subtitle')->nullable()->after('title');
            $table->json('learning_points')->nullable()->after('description');
            $table->json('faqs')->nullable()->after('learning_points');
            $table->string('promo_video_url')->nullable()->after('thumbnail');
            $table->string('promo_video_path')->nullable()->after('promo_video_url');
            $table->decimal('sale_price', 8, 2)->nullable()->after('price');
            $table->enum('pricing_type', ['one-time', 'subscription', 'plans'])->default('one-time')->after('sale_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'subtitle',
                'learning_points',
                'faqs',
                'promo_video_url',
                'promo_video_path',
                'sale_price',
                'pricing_type',
            ]);
        });
    }
};
