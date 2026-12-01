<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couple_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Calon Suami (Groom)
            $table->string('groom_nik', 16)->index();
            $table->string('groom_name', 150);
            $table->string('groom_birth_place', 100);
            $table->date('groom_birth_date');
            $table->string('groom_religion', 30)->default('Islam');
            $table->enum('groom_marital_status', ['jejaka', 'duda_cerai', 'duda_mati'])->default('jejaka');
            $table->string('groom_job', 100);
            $table->text('groom_address');
            $table->string('groom_photo')->nullable();

            // Calon Istri (Bride)
            $table->string('bride_nik', 16)->index();
            $table->string('bride_name', 150);
            $table->string('bride_birth_place', 100);
            $table->date('bride_birth_date');
            $table->string('bride_religion', 30)->default('Islam');
            $table->enum('bride_marital_status', ['perawan', 'janda_cerai', 'janda_mati'])->default('perawan');
            $table->string('bride_job', 100);
            $table->text('bride_address');
            $table->string('bride_photo')->nullable();

            // Data Wali
            $table->enum('guardian_type', ['nasab', 'hakim'])->default('nasab');
            $table->string('guardian_relation', 50)->nullable();
            $table->string('guardian_nik', 16)->nullable();
            $table->string('guardian_name', 150)->nullable();
            $table->date('guardian_birth_date')->nullable();
            $table->text('guardian_address')->nullable();

            $table->timestamps();
        });

        Schema::create('marriage_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number', 35)->unique();
            $table->foreignId('couple_profile_id')->constrained('couple_profiles')->onDelete('cascade');
            $table->enum('application_type', ['reguler', 'nikah_massal'])->default('reguler');
            $table->text('dowry_description');
            $table->decimal('dowry_nominal', 15, 2)->nullable();
            $table->string('contract_language', 50)->default('Indonesia');
            $table->enum('venue_type', ['di_kua', 'luar_kua'])->default('di_kua');
            $table->text('venue_address')->nullable();
            $table->date('proposed_date');
            $table->time('proposed_time');
            $table->enum('status', ['draft', 'submitted', 'in_review', 'revision_needed', 'verified', 'rejected'])->default('draft');
            $table->text('notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marriage_applications');
        Schema::dropIfExists('couple_profiles');
    }
};
