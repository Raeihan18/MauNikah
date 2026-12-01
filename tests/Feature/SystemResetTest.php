<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\ApplicationDocument;
use App\Models\CoupleProfile;
use App\Models\DocumentVerification;
use App\Models\InvitationPhoto;
use App\Models\InvitationWish;
use App\Models\MarriageApplication;
use App\Models\MarriageSchedule;
use App\Models\Notification;
use App\Models\OfficiantAssignment;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SystemResetTest extends TestCase
{
    protected function getSuperAdmin(): User
    {
        return User::where('email', 'superadmin@maunikah.test')->firstOrFail();
    }

    public function test_guest_cannot_access_reset_page(): void
    {
        $response = $this->get('/superadmin/pengaturan/reset');
        $response->assertRedirect('/login');
    }

    public function test_non_superadmin_roles_are_forbidden(): void
    {
        $roles = [
            'pengantin@maunikah.test',
            'verifikator@maunikah.test',
            'penghulu@maunikah.test',
            'admin@maunikah.test',
        ];

        foreach ($roles as $email) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $response = $this->actingAs($user)->get('/superadmin/pengaturan/reset');
                $response->assertStatus(403);

                $postResponse = $this->actingAs($user)->post('/superadmin/pengaturan/reset', [
                    'confirmation_phrase' => 'RESET SELURUH DATA MAUNIKAH',
                ]);
                $postResponse->assertStatus(403);
            }
        }
    }

    public function test_superadmin_can_view_reset_page(): void
    {
        $superAdmin = $this->getSuperAdmin();

        $response = $this->actingAs($superAdmin)->get('/superadmin/pengaturan/reset');
        $response->assertStatus(200)
            ->assertSee('Reset Seluruh Data Sistem')
            ->assertSee('RESET SELURUH DATA MAUNIKAH')
            ->assertSee('ZONA BERBAHAYA (DANGER ZONE)')
            ->assertSee('Data yang Akan Dihapus Bersih')
            ->assertSee('Data yang Tetap Dipertahankan (Aman)');
    }

    public function test_reset_fails_with_invalid_confirmation_phrase(): void
    {
        $superAdmin = $this->getSuperAdmin();

        $response = $this->actingAs($superAdmin)->post('/superadmin/pengaturan/reset', [
            'confirmation_phrase' => 'WRONG PHRASE',
        ]);

        $response->assertSessionHas('error');
    }

    public function test_superadmin_can_execute_full_system_reset_successfully(): void
    {
        $superAdmin = $this->getSuperAdmin();
        $pengantin = User::where('email', 'pengantin@maunikah.test')->firstOrFail();

        // 1. Ensure dummy operational records exist before reset
        $profile = CoupleProfile::firstOrCreate(
            ['user_id' => $pengantin->id],
            [
                'groom_nik' => '3201123456780001',
                'groom_name' => 'Calon Suami Pengujian',
                'groom_birth_place' => 'Jakarta',
                'groom_birth_date' => '1998-05-14',
                'groom_marital_status' => 'jejaka',
                'groom_job' => 'Software Engineer',
                'groom_address' => 'Jakarta Selatan',
                'bride_nik' => '3201123456780002',
                'bride_name' => 'Calon Istri Pengujian',
                'bride_birth_place' => 'Bandung',
                'bride_birth_date' => '2000-08-20',
                'bride_marital_status' => 'perawan',
                'bride_job' => 'Guru',
                'bride_address' => 'Bandung',
                'guardian_type' => 'nasab',
            ]
        );

        $app = MarriageApplication::firstOrCreate(
            ['couple_profile_id' => $profile->id],
            [
                'application_number' => 'MN-TEST-RESET-01',
                'application_type' => 'reguler',
                'dowry_description' => 'Emas 10 Gram dan Seperangkat Alat Sholat',
                'contract_language' => 'Indonesia',
                'venue_type' => 'di_kua',
                'venue_address' => 'Kantor Urusan Agama',
                'proposed_date' => '2026-12-12',
                'proposed_time' => '09:00:00',
                'status' => 'draft',
            ]
        );

        Notification::create([
            'user_id' => $pengantin->id,
            'title' => 'Test Notification Before Reset',
            'message' => 'Ini adalah notifikasi test',
            'type' => 'info',
            'is_read' => false,
        ]);

        // 2. Perform the Reset
        $response = $this->actingAs($superAdmin)->post('/superadmin/pengaturan/reset', [
            'confirmation_phrase' => 'RESET SELURUH DATA MAUNIKAH',
        ]);

        $response->assertRedirect('/superadmin/pengaturan/reset')
            ->assertSessionHas('success');

        // 3. Assert all operational tables are now empty (0 rows)
        $this->assertEquals(0, CoupleProfile::count(), 'Couple profiles should be empty.');
        $this->assertEquals(0, MarriageApplication::count(), 'Marriage applications should be empty.');
        $this->assertEquals(0, ApplicationDocument::count(), 'Application documents should be empty.');
        $this->assertEquals(0, DocumentVerification::count(), 'Document verifications should be empty.');
        $this->assertEquals(0, MarriageSchedule::count(), 'Marriage schedules should be empty.');
        $this->assertEquals(0, OfficiantAssignment::count(), 'Officiant assignments should be empty.');
        $this->assertEquals(0, WeddingInvitation::count(), 'Wedding invitations should be empty.');
        $this->assertEquals(0, InvitationPhoto::count(), 'Invitation photos should be empty.');
        $this->assertEquals(0, InvitationWish::count(), 'Invitation wishes should be empty.');

        // 4. Assert preserved entities are intact
        $this->assertGreaterThanOrEqual(5, User::count(), 'Users should not be deleted.');
        $this->assertGreaterThanOrEqual(5, Role::count(), 'Roles should not be deleted.');
        $this->assertNotNull(User::where('email', 'superadmin@maunikah.test')->first(), 'Super Admin account preserved.');
        $this->assertNotNull(User::where('email', 'admin@maunikah.test')->first(), 'Admin KUA account preserved.');
        $this->assertNotNull(User::where('email', 'penghulu@maunikah.test')->first(), 'Penghulu account preserved.');
        $this->assertNotNull(User::where('email', 'verifikator@maunikah.test')->first(), 'Verifikator account preserved.');
        $this->assertNotNull(User::where('email', 'pengantin@maunikah.test')->first(), 'Calon Pengantin account preserved.');

        // 5. Assert ActivityLog recorded the reset event
        $resetLog = ActivityLog::where('action', 'SYSTEM_DATA_RESET')->first();
        $this->assertNotNull($resetLog, 'Reset action must be recorded in ActivityLog.');
        $this->assertEquals($superAdmin->id, $resetLog->user_id);

        // 6. Assert Calon Pengantin can log in and visit their dashboard fresh
        $pengantinResponse = $this->actingAs($pengantin)->get('/pengantin/dashboard');
        $pengantinResponse->assertStatus(200);

        // 7. Assert Admin KUA can visit dashboard with clean 0 count
        $admin = User::where('email', 'admin@maunikah.test')->firstOrFail();
        $adminResponse = $this->actingAs($admin)->get('/admin/dashboard');
        $adminResponse->assertStatus(200);

        // 8. Assert Verifier can visit dashboard with clean status
        $verifier = User::where('email', 'verifikator@maunikah.test')->firstOrFail();
        $verifierResponse = $this->actingAs($verifier)->get('/verifikator/dashboard');
        $verifierResponse->assertStatus(200);

        // 9. Assert Penghulu can visit dashboard with clean status
        $penghulu = User::where('email', 'penghulu@maunikah.test')->firstOrFail();
        $penghuluResponse = $this->actingAs($penghulu)->get('/penghulu/dashboard');
        $penghuluResponse->assertStatus(200);

        // 10. Re-seed demo operational data so subsequent tests and local dev preview remain populated
        \Illuminate\Support\Facades\Artisan::call('db:seed');
    }
}
