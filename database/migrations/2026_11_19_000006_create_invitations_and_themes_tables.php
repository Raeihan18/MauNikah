<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wedding_themes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('blade_view', 100);
            $table->string('thumbnail')->nullable();
            $table->json('color_palette')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('wedding_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('couple_profile_id')->unique()->constrained('couple_profiles')->onDelete('cascade');
            $table->foreignId('wedding_theme_id')->constrained('wedding_themes')->onDelete('cascade');
            $table->string('slug', 100)->unique();
            $table->string('subdomain', 50)->nullable()->unique();
            $table->string('groom_nickname', 50)->nullable();
            $table->string('bride_nickname', 50)->nullable();
            $table->string('groom_parents', 150)->nullable();
            $table->string('bride_parents', 150)->nullable();
            $table->string('quote_title', 150)->nullable();
            $table->text('quote_body')->nullable();
            $table->string('audio_background')->nullable();
            $table->json('gallery_photos')->nullable();
            $table->json('event_details')->nullable(); // akad & resepsi time, place, map
            $table->string('streaming_link')->nullable();
            $table->boolean('enable_rsvp')->default(true);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('invitation_wishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wedding_invitation_id')->constrained('wedding_invitations')->onDelete('cascade');
            $table->string('guest_name', 100);
            $table->enum('attendance_status', ['hadir', 'tidak_hadir', 'ragu'])->default('hadir');
            $table->text('message');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_wishes');
        Schema::dropIfExists('wedding_invitations');
        Schema::dropIfExists('wedding_themes');
    }
};
