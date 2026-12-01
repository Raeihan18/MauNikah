<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marriage_requirements', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->enum('target_party', ['groom', 'bride', 'both'])->default('both');
            $table->string('condition_key', 50)->default('always'); // always, groom_divorced, groom_widowed, bride_divorced, bride_widowed, under_19, non_kua, wali_hakim
            $table->boolean('is_mandatory')->default(true);
            $table->string('allowed_formats', 100)->default('pdf,jpg,jpeg,png');
            $table->integer('max_size_kb')->default(2048);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marriage_application_id')->constrained('marriage_applications')->onDelete('cascade');
            $table->foreignId('requirement_id')->constrained('marriage_requirements')->onDelete('cascade');
            $table->string('file_path');
            $table->string('original_name');
            $table->integer('file_size');
            $table->string('mime_type', 50);
            $table->enum('status', ['pending', 'approved', 'rejected', 'revision_needed'])->default('pending');
            $table->timestamps();
        });

        Schema::create('document_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_document_id')->constrained('application_documents')->onDelete('cascade');
            $table->foreignId('verifier_id')->constrained('users')->onDelete('cascade');
            $table->enum('decision', ['approved', 'rejected', 'revision_needed']);
            $table->text('notes')->nullable();
            $table->timestamp('verified_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_verifications');
        Schema::dropIfExists('application_documents');
        Schema::dropIfExists('marriage_requirements');
    }
};
