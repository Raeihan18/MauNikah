<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('couple_profiles', function (Blueprint $table) {
            $table->string('groom_nickname', 50)->nullable()->after('groom_name');
            $table->string('groom_father_name', 150)->nullable()->after('groom_address');
            $table->string('groom_mother_name', 150)->nullable()->after('groom_father_name');
            $table->string('groom_child_order', 50)->nullable()->after('groom_mother_name');

            $table->string('bride_nickname', 50)->nullable()->after('bride_name');
            $table->string('bride_father_name', 150)->nullable()->after('bride_address');
            $table->string('bride_mother_name', 150)->nullable()->after('bride_father_name');
            $table->string('bride_child_order', 50)->nullable()->after('bride_mother_name');
        });
    }

    public function down(): void
    {
        Schema::table('couple_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'groom_nickname',
                'groom_father_name',
                'groom_mother_name',
                'groom_child_order',
                'bride_nickname',
                'bride_father_name',
                'bride_mother_name',
                'bride_child_order',
            ]);
        });
    }
};
