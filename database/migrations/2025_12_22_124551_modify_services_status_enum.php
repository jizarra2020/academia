<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First modify the enum to include all statuses
        // User statuses: draft, public, hidden
        // Admin statuses: pending, suspended, rejected
        DB::statement("ALTER TABLE services MODIFY COLUMN status ENUM('draft', 'public', 'hidden', 'pending', 'suspended', 'rejected', 'published') DEFAULT 'draft'");

        // Then update existing status values to new ones
        DB::table('services')->where('status', 'published')->update(['status' => 'public']);
        DB::table('services')->where('status', 'pending')->update(['status' => 'draft']);

        // Remove published from enum (no longer needed)
        DB::statement("ALTER TABLE services MODIFY COLUMN status ENUM('draft', 'public', 'hidden', 'pending', 'suspended', 'rejected') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back published to enum
        DB::statement("ALTER TABLE services MODIFY COLUMN status ENUM('draft', 'public', 'hidden', 'pending', 'suspended', 'rejected', 'published') DEFAULT 'draft'");

        // Revert status values
        DB::table('services')->where('status', 'public')->update(['status' => 'published']);
        DB::table('services')->where('status', 'draft')->update(['status' => 'pending']);

        // Restore original enum
        DB::statement("ALTER TABLE services MODIFY COLUMN status ENUM('published', 'pending', 'suspended', 'rejected') DEFAULT 'pending'");
    }
};
