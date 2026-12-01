<?php

namespace Tests\Feature;

use App\Models\ApplicationDocument;
use App\Models\CoupleProfile;
use App\Models\MarriageApplication;
use App\Models\MarriageRequirement;
use App\Models\Officiant;
use App\Models\User;
use App\Models\WeddingInvitation;
use App\Services\RequirementEngine;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MauNikahWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dynamic_requirement_engine_logic(): void
    {
        $engine = new RequirementEngine();
        $user = User::where('email', 'pengantin@maunikah.test')->first();
        $profile = $user->coupleProfile;
        $app = $profile->applications()->first();
        if (!$app) {
            $app = MarriageApplication::create([
                'couple_profile_id' => $profile->id,
                'application_number' => 'MN-TEST-001',
                'application_type' => 'reguler',
                'dowry_description' => 'Logam Mulia 10 Gram',
                'contract_language' => 'Indonesia',
                'venue_type' => 'di_kua',
                'proposed_date' => now()->addDays(20)->toDateString(),
                'proposed_time' => '09:00:00',
                'status' => 'draft',
            ]);
        }

        // 1. Regular Jejaka & Perawan -> standard requirements
        $profile->update([
            'groom_marital_status' => 'jejaka',
            'bride_marital_status' => 'perawan',
            'guardian_type' => 'nasab',
        ]);
        $app->update(['venue_type' => 'di_kua']);

        $reqs = $engine->getApplicableRequirements($profile, $app);
        $this->assertFalse($reqs->contains('code', 'REQ_AKTA_CERAI_PRIA'));
        $this->assertFalse($reqs->contains('code', 'REQ_PNBP_LUAR_KUA'));

        // 2. Duda Cerai & Luar KUA -> must require Akta Cerai & PNBP
        $profile->update([
            'groom_marital_status' => 'duda_cerai',
        ]);
        $app->update(['venue_type' => 'luar_kua']);

        $reqsUpdated = $engine->getApplicableRequirements($profile, $app);
        $this->assertTrue($reqsUpdated->contains('code', 'REQ_AKTA_CERAI_PRIA'));
        $this->assertTrue($reqsUpdated->contains('code', 'REQ_PNBP_LUAR_KUA'));

        // Reset back to standard jejaka and di_kua
        $profile->update([
            'groom_marital_status' => 'jejaka',
            'bride_marital_status' => 'perawan',
            'guardian_type' => 'nasab',
        ]);
        $app->update(['venue_type' => 'di_kua']);
    }

    public function test_guest_can_submit_rsvp_wish(): void
    {
        $user = User::where('email', 'pengantin@maunikah.test')->first();
        $profile = $user->coupleProfile;
        $invitation = WeddingInvitation::firstOrCreate(
            ['couple_profile_id' => $profile->id],
            [
                'wedding_theme_id' => 1,
                'slug' => 'undangan-test-' . $profile->id,
                'is_published' => true,
            ]
        );

        $response = $this->post('/undangan/' . $invitation->slug . '/wish', [
            'guest_name' => 'Budi Santoso',
            'attendance_status' => 'hadir',
            'message' => 'Selamat menempuh hidup baru semoga sakinah mawaddah warahmah!',
        ]);

        $response->assertSessionHas('wish_success');
        $this->assertDatabaseHas('invitation_wishes', [
            'wedding_invitation_id' => $invitation->id,
            'guest_name' => 'Budi Santoso',
            'attendance_status' => 'hadir',
        ]);
    }

    public function test_admin_can_schedule_and_assign_officiant(): void
    {
        $admin = User::where('email', 'admin@maunikah.test')->first();
        $officiant = Officiant::first();
        $app = MarriageApplication::first();
        if (!$app) {
            $user = User::where('email', 'pengantin@maunikah.test')->first();
            $app = MarriageApplication::create([
                'couple_profile_id' => $user->coupleProfile->id,
                'application_number' => 'MN-TEST-SCHED',
                'application_type' => 'reguler',
                'dowry_description' => 'Logam Mulia 10 Gram',
                'contract_language' => 'Indonesia',
                'venue_type' => 'di_kua',
                'proposed_date' => now()->addDays(20)->toDateString(),
                'proposed_time' => '09:00:00',
                'status' => 'submitted',
            ]);
        }

        $response = $this->actingAs($admin)->post('/admin/jadwal/store', [
            'marriage_application_id' => $app->id,
            'officiant_id' => $officiant->id,
            'scheduled_date' => now()->addDays(15)->toDateString(),
            'scheduled_time' => '10:00',
            'location_name' => 'Masjid Raya Menteng',
            'location_address' => 'Jl. Menteng Raya No. 1, Jakarta Pusat',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('marriage_schedules', [
            'marriage_application_id' => $app->id,
            'location_name' => 'Masjid Raya Menteng',
        ]);
    }
}
