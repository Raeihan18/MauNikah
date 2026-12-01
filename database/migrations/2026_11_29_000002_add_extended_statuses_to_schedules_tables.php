<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add 'scheduled' and 'completed' to marriage_applications.status
        DB::statement("ALTER TABLE marriage_applications MODIFY COLUMN status ENUM('draft', 'submitted', 'in_review', 'revision_needed', 'verified', 'scheduled', 'completed', 'rejected') DEFAULT 'draft'");

        // Add 'ready' and 'rescheduled' to marriage_schedules.status
        DB::statement("ALTER TABLE marriage_schedules MODIFY COLUMN status ENUM('scheduled', 'in_progress', 'ready', 'completed', 'cancelled', 'rescheduled') DEFAULT 'scheduled'");

        // Add 'ready' to officiant_assignments.status
        DB::statement("ALTER TABLE officiant_assignments MODIFY COLUMN status ENUM('assigned', 'accepted', 'declined', 'ready', 'completed') DEFAULT 'assigned'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE officiant_assignments MODIFY COLUMN status ENUM('assigned', 'accepted', 'declined', 'completed') DEFAULT 'assigned'");
        DB::statement("ALTER TABLE marriage_schedules MODIFY COLUMN status ENUM('scheduled', 'in_progress', 'completed', 'cancelled') DEFAULT 'scheduled'");
        DB::statement("ALTER TABLE marriage_applications MODIFY COLUMN status ENUM('draft', 'submitted', 'in_review', 'revision_needed', 'verified', 'rejected') DEFAULT 'draft'");
    }
};
