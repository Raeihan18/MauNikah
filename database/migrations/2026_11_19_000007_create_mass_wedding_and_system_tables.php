<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mass_wedding_events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('banner_image')->nullable();
            $table->date('event_date')->index();
            $table->time('event_time');
            $table->string('location_name', 150);
            $table->text('location_address');
            $table->integer('quota')->default(50);
            $table->date('registration_start');
            $table->date('registration_end');
            $table->text('description');
            $table->text('special_conditions')->nullable();
            $table->enum('status', ['draft', 'open', 'closed', 'ongoing', 'completed'])->default('open');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('mass_wedding_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 35)->unique();
            $table->foreignId('mass_wedding_event_id')->constrained('mass_wedding_events')->onDelete('cascade');
            $table->foreignId('couple_profile_id')->constrained('couple_profiles')->onDelete('cascade');
            $table->enum('status', ['submitted', 'approved', 'rejected'])->default('submitted');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('image_url');
            $table->string('link_url')->nullable();
            $table->enum('position', ['home_hero', 'mass_wedding', 'announcement'])->default('home_hero');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('category', 60)->default('Alur Nikah');
            $table->longText('content');
            $table->integer('order_index')->default(0);
            $table->boolean('is_published')->default(true);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('title', 150);
            $table->text('message');
            $table->string('type', 40)->default('info');
            $table->string('action_url')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 100);
            $table->string('module', 50)->default('general');
            $table->text('description');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('guides');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('mass_wedding_registrations');
        Schema::dropIfExists('mass_wedding_events');
    }
};
