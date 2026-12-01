<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('couple_profiles', function (Blueprint $table) {
            $table->string('groom_gender', 20)->default('Laki-laki')->after('groom_birth_date');
            $table->string('groom_education', 50)->nullable()->after('groom_job');
            $table->string('groom_citizenship', 50)->default('WNI')->after('groom_education');
            $table->string('groom_phone', 25)->nullable()->after('groom_citizenship');
            $table->string('groom_email', 150)->nullable()->after('groom_phone');

            $table->string('bride_gender', 20)->default('Perempuan')->after('bride_birth_date');
            $table->string('bride_education', 50)->nullable()->after('bride_job');
            $table->string('bride_citizenship', 50)->default('WNI')->after('bride_education');
            $table->string('bride_phone', 25)->nullable()->after('bride_citizenship');
            $table->string('bride_email', 150)->nullable()->after('bride_phone');
        });
    }

    public function down(): void
    {
        Schema::table('couple_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'groom_gender',
                'groom_education',
                'groom_citizenship',
                'groom_phone',
                'groom_email',
                'bride_gender',
                'bride_education',
                'bride_citizenship',
                'bride_phone',
                'bride_email',
            ]);
        });
    }
};
