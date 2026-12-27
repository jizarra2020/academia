<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Iniciado, Avanzado, etc.
            $table->decimal('commission_percentage', 5, 2)->default(0);
            $table->decimal('sales_requirement', 10, 2)->default(0); // Amount needed to reach this level
            $table->string('icon')->default('rocket');
            $table->string('color')->default('blue');
            $table->timestamps();
        });

        // Insert default levels based on the view
        DB::table('affiliate_levels')->insert([
            ['name' => 'Iniciado', 'commission_percentage' => 20, 'sales_requirement' => 0, 'icon' => 'rocket', 'color' => 'blue', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Avanzado', 'commission_percentage' => 25, 'sales_requirement' => 100, 'icon' => 'trending-up', 'color' => 'green', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Experto', 'commission_percentage' => 30, 'sales_requirement' => 500, 'icon' => 'diamond', 'color' => 'purple', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Master', 'commission_percentage' => 50, 'sales_requirement' => 1000, 'icon' => 'crown', 'color' => 'gold', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_levels');
    }
};
