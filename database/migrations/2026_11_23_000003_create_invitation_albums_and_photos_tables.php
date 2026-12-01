<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_albums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wedding_invitation_id')->constrained('wedding_invitations')->onDelete('cascade');
            $table->string('category', 50)->default('prewedding'); // prewedding, groom, bride, lamaran, together, memories
            $table->string('title', 100);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('cover_photo_id')->nullable();
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });

        Schema::create('invitation_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_album_id')->constrained('invitation_albums')->onDelete('cascade');
            $table->string('file_path', 255);
            $table->string('caption', 255)->nullable();
            $table->integer('order_index')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_photos');
        Schema::dropIfExists('invitation_albums');
    }
};
