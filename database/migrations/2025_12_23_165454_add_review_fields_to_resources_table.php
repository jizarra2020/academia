<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            // Review workflow fields
            $table->text('partner_notes')->nullable()->after('status');       // Notes from partner to reviewer
            $table->text('admin_notes')->nullable()->after('partner_notes');   // Notes/reason from admin
            $table->timestamp('submitted_at')->nullable()->after('admin_notes'); // When submitted for review
            $table->timestamp('reviewed_at')->nullable()->after('submitted_at');  // When reviewed
            $table->foreignId('reviewed_by')->nullable()->after('reviewed_at')
                ->constrained('users')->nullOnDelete();    // Admin who reviewed
        });

        // Update status column to use specific values (MySQL ENUM behavior via check or just ensure values are consistent)
        // Note: Laravel doesn't have native ENUM change support, so we'll keep it as string but document allowed values
        // The allowed values are: draft, pending, active, rejected, hidden

        // Migrate any invalid statuses to 'draft'
        DB::table('resources')
            ->whereNotIn('status', ['draft', 'pending', 'active', 'rejected', 'hidden'])
            ->update(['status' => 'draft']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropColumn([
                'partner_notes',
                'admin_notes',
                'submitted_at',
                'reviewed_at',
                'reviewed_by',
            ]);
        });
    }
};
