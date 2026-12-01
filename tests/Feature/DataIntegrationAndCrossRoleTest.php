<?php

namespace Tests\Feature;

use App\Models\CoupleProfile;
use App\Models\MarriageApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DataIntegrationAndCrossRoleTest extends TestCase
{
    use DatabaseTransactions;
    public function test_calon_pengantin_can_save_full_biodata_and_sync_all_fields(): void
    {
        $user = User::where('email', 'pengantin@maunikah.test')->first();
        $this->assertNotNull($user);

        $response = $this->actingAs($user)->post(route('pengantin.profile.update'), [
            'groom_nik' => '3273012511010001',
            'groom_name' => 'Muhammad Raeihan Nur',
            'groom_nickname' => 'Raeihan',
            'groom_birth_place' => 'Bandung',
            'groom_birth_date' => '2001-11-25',
            'groom_gender' => 'Laki-laki',
            'groom_religion' => 'Islam',
            'groom_marital_status' => 'jejaka',
            'groom_job' => 'Karyawan Swasta',
            'groom_education' => 'Sarjana (S1 / D4)',
            'groom_citizenship' => 'WNI',
            'groom_phone' => '081234567894',
            'groom_email' => 'pengantin@maunikah.test',
            'groom_address' => 'Jl. Sukajadi No. 120, RT 03/RW 05, Pasteur, Sukajadi, Kota Bandung',
            'groom_father_name' => 'H. Hendra Pratama',
            'groom_mother_name' => 'Hj. Wulandari',
            'groom_child_order' => 'Putra Pertama',
            'bride_nik' => '3273022511030002',
            'bride_name' => 'Siti Anisa Rahmawati',
            'bride_nickname' => 'Anisa',
            'bride_birth_place' => 'Bandung',
            'bride_birth_date' => '2003-11-25',
            'bride_gender' => 'Perempuan',
            'bride_religion' => 'Islam',
            'bride_marital_status' => 'perawan',
            'bride_job' => 'Tenaga Medis',
            'bride_education' => 'Sarjana (S1 / D4)',
            'bride_citizenship' => 'WNI',
            'bride_phone' => '081298765432',
            'bride_email' => 'anisa.rahmawati@gmail.com',
            'bride_address' => 'Jl. Dr. Setiabudi No. 45, RT 02/RW 03, Gegerkalong, Sukasari, Kota Bandung',
            'bride_father_name' => 'H. Bambang Sulistyo',
            'bride_mother_name' => 'Hj. Siti Fatimah',
            'bride_child_order' => 'Putri Kedua',
            'guardian_type' => 'nasab',
            'guardian_name' => 'H. Bambang Sulistyo',
            'guardian_relation' => 'Ayah Kandung',
            'guardian_nik' => '3273021005700001',
            'guardian_address' => 'Jl. Dr. Setiabudi No. 45, Kota Bandung',
        ]);

        $response->assertRedirect(route('pengantin.profile'));
        $response->assertSessionHas('success');

        $profile = $user->fresh()->coupleProfile;
        $this->assertEquals('Muhammad Raeihan Nur', $profile->groom_name);
        $this->assertEquals('3273012511010001', $profile->groom_nik);
        $this->assertEquals('Siti Anisa Rahmawati', $profile->bride_name);
        $this->assertEquals('3273022511030002', $profile->bride_nik);
        $this->assertEquals('Bandung, 25 Nov 2001', $profile->groom_ttl_formatted);
        $this->assertEquals('Bandung, 25 Nov 2003', $profile->bride_ttl_formatted);
        $this->assertEquals('Muhammad Raeihan Nur & Siti Anisa Rahmawati', $user->fresh()->name);
    }

    public function test_verifikator_reads_synchronized_biodata_on_queue(): void
    {
        $verifikator = User::where('email', 'verifikator@maunikah.test')->first();
        $this->assertNotNull($verifikator);

        $response = $this->actingAs($verifikator)->get(route('verifikator.applications'));
        $response->assertStatus(200);
        $response->assertSee('Muhammad Raeihan Nur');
        $response->assertSee('3273012511010001');
        $response->assertSee('Siti Anisa Rahmawati');
        $response->assertSee('3273022511030002');
        $response->assertSee('Bandung, 25 Nov 2001');
        $response->assertSee('Bandung, 25 Nov 2003');
        $response->assertSee('Perjaka');
        $response->assertSee('Perawan');
    }

    public function test_verifikator_detail_page_displays_complete_identity_cards(): void
    {
        $verifikator = User::where('email', 'verifikator@maunikah.test')->first();
        $this->assertNotNull($verifikator);

        $application = MarriageApplication::where('application_number', 'MN-202611-0001')->with('coupleProfile')->first();
        $this->assertNotNull($application);
        $cp = $application->coupleProfile;

        $response = $this->actingAs($verifikator)->get(route('verifikator.applications.show', $application->id));
        $response->assertStatus(200);

        // Calon Suami card dynamically matches stored DB values
        $response->assertSee('Calon Suami (Mempelai Pria)');
        $response->assertSee($cp->groom_name_display);
        $response->assertSee($cp->groom_nik_display);
        $response->assertSee($cp->groom_ttl_formatted);
        $response->assertSee($cp->groom_marital_status_label);
        $response->assertSee($cp->groom_job_display);

        // Calon Istri card dynamically matches stored DB values
        $response->assertSee('Calon Istri (Mempelai Wanita)');
        $response->assertSee($cp->bride_name_display);
        $response->assertSee($cp->bride_nik_display);
        $response->assertSee($cp->bride_ttl_formatted);
        $response->assertSee($cp->bride_marital_status_label);
        $response->assertSee($cp->bride_job_display);
    }

    public function test_admin_kua_reads_synchronized_couple_data(): void
    {
        $admin = User::where('email', 'admin@maunikah.test')->first();
        $this->assertNotNull($admin);

        $response = $this->actingAs($admin)->get(route('admin.couples'));
        $response->assertStatus(200);
        $response->assertSee('MN-202611-0001');
        $response->assertSee('Muhammad Raeihan Nur');
        $response->assertSee('Siti Anisa Rahmawati');
        $response->assertSee('3273012511010001');
        $response->assertSee('3273022511030002');
    }

    public function test_marriage_application_has_user_relation_through_couple_profile(): void
    {
        $application = MarriageApplication::first();
        $this->assertNotNull($application);
        $this->assertInstanceOf(User::class, $application->user);
        $this->assertEquals($application->coupleProfile->user_id, $application->user->id);
    }
}
