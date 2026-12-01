<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('officiants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nip', 30)->unique();
            $table->string('specialization', 100)->nullable();
            $table->string('assigned_kua', 100)->default('KUA Kecamatan');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        Schema::create('marriage_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marriage_application_id')->unique()->constrained('marriage_applications')->onDelete('cascade');
            $table->date('scheduled_date')->index();
            $table->time('scheduled_time');
            $table->string('location_name', 150);
            $table->text('location_address');
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled'])->default('scheduled');
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('officiant_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marriage_schedule_id')->constrained('marriage_schedules')->onDelete('cascade');
            $table->foreignId('officiant_id')->constrained('officiants')->onDelete('cascade');
            $table->enum('status', ['assigned', 'accepted', 'declined', 'completed'])->default('assigned');
            $table->text('decline_reason')->nullable();
            $table->text('field_notes')->nullable();
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('officiant_assignments');
        Schema::dropIfExists('marriage_schedules');
        Schema::dropIfExists('officiants');
    }
};
