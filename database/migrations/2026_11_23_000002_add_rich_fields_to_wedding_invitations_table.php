<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->json('love_stories')->nullable()->after('gallery_photos');
            $table->json('bank_accounts')->nullable()->after('love_stories');
            $table->text('gift_address')->nullable()->after('bank_accounts');
            $table->string('dress_code', 100)->nullable()->after('streaming_link');
            $table->unsignedInteger('views_count')->default(0)->after('is_published');
        });

        Schema::table('invitation_wishes', function (Blueprint $table) {
            $table->unsignedTinyInteger('pax')->default(1)->after('attendance_status');
        });
    }

    public function down(): void
    {
        Schema::table('invitation_wishes', function (Blueprint $table) {
            $table->dropColumn('pax');
        });

        Schema::table('wedding_invitations', function (Blueprint $table) {
            $table->dropColumn([
                'love_stories',
                'bank_accounts',
                'gift_address',
                'dress_code',
                'views_count',
            ]);
        });
    }
};
