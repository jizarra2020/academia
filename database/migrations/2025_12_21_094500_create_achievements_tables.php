<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('icon')->default('trophy'); // Ion-icon name or emoji
            $table->string('color')->default('gold'); // gold, blue, red, etc.

            // Logic for auto-awarding
            $table->string('trigger_type')->default('manual'); // manual, role, count, amount, time
            $table->string('trigger_event')->nullable(); // e.g., 'blogs', 'sales', 'vip' (subtype)
            $table->string('trigger_value')->nullable(); // e.g., '10', '1000' (target value)

            $table->integer('xp')->default(0);
            $table->timestamps();
        });

        Schema::create('user_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('achievement_id')->constrained()->cascadeOnDelete();
            $table->timestamp('awarded_at')->useCurrent();
            $table->timestamps();

            $table->unique(['user_id', 'achievement_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_achievements');
        Schema::dropIfExists('achievements');
    }
};
