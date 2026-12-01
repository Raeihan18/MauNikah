<?php

namespace Tests\Feature;

use App\Models\CoupleProfile;
use App\Models\User;
use App\Models\WeddingInvitation;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoUploadTest extends TestCase
{
    use DatabaseTransactions;
    public function test_calon_pengantin_can_upload_and_replace_mempelai_photos(): void
    {
        Storage::fake('public');

        $user = User::where('email', 'pengantin@maunikah.test')->first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Calon Pengantin',
                'email' => 'pengantin@maunikah.test',
                'password' => bcrypt('password'),
            ]);
            $user->assignRole('calon_pengantin');
        }

        $profile = $user->coupleProfile;
        if (!$profile) {
            $profile = CoupleProfile::create([
                'user_id' => $user->id,
                'groom_nik' => '3201010101010001',
                'groom_name' => '',
                'groom_nickname' => '',
                'groom_birth_place' => 'Jakarta',
                'groom_birth_date' => '1998-05-14',
                'groom_marital_status' => 'jejaka',
                'groom_job' => 'Engineer',
                'groom_address' => 'Jakarta',
                'bride_nik' => '3201010101010002',
                'bride_name' => '',
                'bride_nickname' => '',
                'bride_birth_place' => 'Bandung',
                'bride_birth_date' => '2000-08-20',
                'bride_marital_status' => 'perawan',
                'bride_job' => 'Dokter',
                'bride_address' => 'Bandung',
                'guardian_type' => 'nasab',
                'guardian_name' => 'H. Bambang',
            ]);
        }

        // Reset photos to null for clean testing
        $profile->update([
            'groom_photo' => null,
            'bride_photo' => null,
        ]);

        // 1. Initial state: no photos, should return default SVG avatars
        $invitation = WeddingInvitation::firstOrCreate(
            ['couple_profile_id' => $profile->id],
            [
                'wedding_theme_id' => 1,
                'slug' => 'test-pasangan-' . uniqid(),
                'groom_nickname' => '',
                'bride_nickname' => '',
                'is_published' => true,
            ]
        );

        $this->assertStringContainsString('avatar-groom.svg', $invitation->groom_photo_url);
        $this->assertStringContainsString('avatar-bride.svg', $invitation->bride_photo_url);

        // 2. Upload groom and bride face photos via quick photo modal endpoint
        $groomFile = UploadedFile::fake()->image('muka_mempelai_pria.jpg', 600, 600);
        $brideFile = UploadedFile::fake()->image('muka_mempelai_wanita.png', 600, 600);

        $response = $this->actingAs($user)->post(route('pengantin.photos.update'), [
            'groom_photo' => $groomFile,
            'bride_photo' => $brideFile,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $profile->refresh();
        $this->assertNotNull($profile->groom_photo);
        $this->assertNotNull($profile->bride_photo);
        $this->assertStringStartsWith('/storage/photos/', $profile->groom_photo);
        $this->assertStringStartsWith('/storage/photos/', $profile->bride_photo);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $profile->groom_photo));
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $profile->bride_photo));

        // 3. Digital invitation model now reflects actual photos
        $this->assertEquals($profile->groom_photo, $invitation->fresh()->groom_photo_url);
        $this->assertEquals($profile->bride_photo, $invitation->fresh()->bride_photo_url);

        // 4. Invitation builder page renders with uploaded photos and modal trigger
        $builderResponse = $this->actingAs($user)->get(route('pengantin.invitation'));
        $builderResponse->assertStatus(200)
            ->assertSee($profile->groom_photo)
            ->assertSee($profile->bride_photo)
            ->assertSee('modalGantiFoto')
            ->assertSee('Ganti Foto Mempelai');

        // 5. Test removal option: can revert photo back to default avatar
        $removeResponse = $this->actingAs($user)->post(route('pengantin.photos.update'), [
            'remove_groom_photo' => 1,
        ]);
        $removeResponse->assertRedirect();
        $profile->refresh();
        $this->assertNull($profile->groom_photo);
        $this->assertStringContainsString('avatar-groom.svg', $invitation->fresh()->groom_photo_url);
    }

    public function test_can_sync_mempelai_photo_from_kua_pas_foto_document(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $user = User::where('email', 'pengantin@maunikah.test')->first();
        $profile = $user->coupleProfile;

        // Reset photos
        $profile->update([
            'groom_photo' => null,
            'bride_photo' => null,
        ]);

        $application = $profile->applications()->create([
            'application_number' => 'MN-TEST-SYNC-' . uniqid(),
            'dowry_description' => 'Seperangkat alat sholat',
            'contract_language' => 'Indonesia',
            'proposed_date' => now()->addDays(30)->toDateString(),
            'proposed_time' => '10:00:00',
            'venue_type' => 'di_kua',
            'status' => 'submitted',
        ]);

        $req = \App\Models\MarriageRequirement::where('code', 'REQ_PAS_FOTO')->first()
            ?? \App\Models\MarriageRequirement::first();

        $fakeFilePath = 'private/documents/' . $application->id . '/test_pas_foto.jpg';
        Storage::disk('local')->put($fakeFilePath, 'fake-image-content');

        \App\Models\ApplicationDocument::create([
            'marriage_application_id' => $application->id,
            'requirement_id' => $req->id,
            'original_name' => 'pas_foto_gandeng.jpg',
            'file_path' => $fakeFilePath,
            'file_size' => 1024,
            'mime_type' => 'image/jpeg',
            'status' => 'pending',
        ]);

        // Submit sync request
        $response = $this->actingAs($user)->post(route('pengantin.photos.update'), [
            'sync_from_kua_doc' => 1,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $profile->refresh();
        $this->assertNotNull($profile->groom_photo);
        $this->assertNotNull($profile->bride_photo);
        $this->assertStringStartsWith('/storage/photos/kua_pas_foto_', $profile->groom_photo);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $profile->groom_photo));

        // Clean up test application
        $application->documents()->delete();
        $application->delete();
    }
}
