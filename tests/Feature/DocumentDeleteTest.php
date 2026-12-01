<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\ApplicationDocument;
use App\Models\CoupleProfile;
use App\Models\DocumentVerification;
use App\Models\MarriageApplication;
use App\Models\MarriageRequirement;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentDeleteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
        Storage::fake('local');
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    public function test_calon_pengantin_can_delete_uploaded_document_and_file_is_removed(): void
    {
        $user = User::where('email', 'pengantin@maunikah.test')->firstOrFail();
        $profile = $user->coupleProfile;
        $app = $profile->applications()->latest()->first();
        if (!$app) {
            $app = MarriageApplication::create([
                'couple_profile_id' => $profile->id,
                'application_number' => 'MN-TEST-DEL-01',
                'application_type' => 'reguler',
                'dowry_description' => 'Emas 5 gram',
                'contract_language' => 'Indonesia',
                'venue_type' => 'di_kua',
                'proposed_date' => now()->addDays(30)->toDateString(),
                'proposed_time' => '10:00:00',
                'status' => 'draft',
            ]);
        }

        $req = MarriageRequirement::firstOrFail();

        // Create a dummy file in storage
        $storedPath = 'private/documents/' . $app->id . '/test_doc_' . time() . '.pdf';
        Storage::put($storedPath, 'Fake PDF document content for testing');
        $this->assertTrue(Storage::exists($storedPath));

        $doc = ApplicationDocument::create([
            'marriage_application_id' => $app->id,
            'requirement_id' => $req->id,
            'file_path' => $storedPath,
            'original_name' => 'KTP_Suami_Original.pdf',
            'file_size' => 1024,
            'mime_type' => 'application/pdf',
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('application_documents', ['id' => $doc->id]);

        // Delete request as calon pengantin
        $response = $this->actingAs($user)->delete(route('pengantin.documents.delete', $doc->id));

        $response->assertSessionHas('success');
        $response->assertRedirect();

        // File must be deleted from storage
        $this->assertFalse(Storage::exists($storedPath));

        // Document record must be deleted from database
        $this->assertDatabaseMissing('application_documents', ['id' => $doc->id]);

        // Activity log must be recorded
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'DELETE_DOCUMENT',
            'module' => 'PENGANTIN',
        ]);

        $latestLog = ActivityLog::where('user_id', $user->id)->where('action', 'DELETE_DOCUMENT')->latest()->first();
        $this->assertNotNull($latestLog);
        $this->assertStringContainsString($req->name, $latestLog->description);
        $this->assertStringContainsString('KTP_Suami_Original.pdf', $latestLog->description);
        $this->assertStringContainsString('Belum Diunggah', $latestLog->description);
    }

    public function test_deleting_verified_document_revokes_verification_and_notifies_staff(): void
    {
        $user = User::where('email', 'pengantin@maunikah.test')->firstOrFail();
        $profile = $user->coupleProfile;
        $app = $profile->applications()->latest()->first();
        $req = MarriageRequirement::firstOrFail();

        $storedPath = 'private/documents/' . $app->id . '/verified_doc_' . time() . '.jpg';
        Storage::put($storedPath, 'Fake JPG content');

        $doc = ApplicationDocument::create([
            'marriage_application_id' => $app->id,
            'requirement_id' => $req->id,
            'file_path' => $storedPath,
            'original_name' => 'Foto_Pengantin_Verified.jpg',
            'file_size' => 2048,
            'mime_type' => 'image/jpeg',
            'status' => 'approved',
        ]);

        // Create verification history
        DocumentVerification::create([
            'application_document_id' => $doc->id,
            'verifier_id' => User::where('email', 'verifikator@maunikah.test')->first()->id ?? 1,
            'decision' => 'approved',
            'notes' => 'Dokumen sah dan jelas.',
            'verified_at' => now(),
        ]);

        // Count notifications before
        $verifikatorUser = User::where('email', 'verifikator@maunikah.test')->first();
        $adminUser = User::where('email', 'admin@maunikah.test')->first();
        $vNotifBefore = Notification::where('user_id', $verifikatorUser->id)->count();

        // Perform delete
        $response = $this->actingAs($user)->delete(route('pengantin.documents.delete', $doc->id));
        $response->assertSessionHas('success');

        // Document and verification must be deleted
        $this->assertDatabaseMissing('application_documents', ['id' => $doc->id]);
        $this->assertDatabaseMissing('document_verifications', ['application_document_id' => $doc->id]);

        // Staff must be notified
        $vNotifAfter = Notification::where('user_id', $verifikatorUser->id)->count();
        $this->assertGreaterThan($vNotifBefore, $vNotifAfter);

        $notification = Notification::where('user_id', $verifikatorUser->id)->latest()->first();
        $this->assertStringContainsString('Dokumen Terverifikasi Dihapus', $notification->title);
        $this->assertStringContainsString($req->name, $notification->message);
    }

    public function test_user_cannot_delete_another_users_document(): void
    {
        $owner = User::where('email', 'pengantin@maunikah.test')->firstOrFail();
        $app = $owner->coupleProfile->applications()->first();
        $req = MarriageRequirement::firstOrFail();

        $storedPath = 'private/documents/' . $app->id . '/secret_doc.pdf';
        Storage::put($storedPath, 'Secret doc');

        $doc = ApplicationDocument::create([
            'marriage_application_id' => $app->id,
            'requirement_id' => $req->id,
            'file_path' => $storedPath,
            'original_name' => 'Secret_Owner_File.pdf',
            'file_size' => 512,
            'mime_type' => 'application/pdf',
            'status' => 'pending',
        ]);

        // Create another couple user
        $attacker = User::factory()->create(['is_active' => true]);
        $attacker->assignRole('calon_pengantin');
        CoupleProfile::create([
            'user_id' => $attacker->id,
            'groom_nik' => '9999999999999991',
            'groom_name' => 'Attacker',
            'groom_birth_place' => 'Jakarta',
            'groom_birth_date' => now()->subYears(25)->toDateString(),
            'groom_marital_status' => 'jejaka',
            'groom_job' => 'Swasta',
            'groom_address' => 'Jakarta',
            'bride_nik' => '9999999999999992',
            'bride_name' => 'Attacker Bride',
            'bride_birth_place' => 'Jakarta',
            'bride_birth_date' => now()->subYears(23)->toDateString(),
            'bride_marital_status' => 'perawan',
            'bride_job' => 'Swasta',
            'bride_address' => 'Jakarta',
            'guardian_type' => 'nasab',
        ]);

        $response = $this->actingAs($attacker)->delete(route('pengantin.documents.delete', $doc->id));
        $response->assertStatus(403);

        // Document and file must still exist
        $this->assertDatabaseHas('application_documents', ['id' => $doc->id]);
        $this->assertTrue(Storage::exists($storedPath));

        // Clean up
        $doc->delete();
        Storage::delete($storedPath);
    }

    public function test_deleted_document_cannot_be_downloaded_returns_404(): void
    {
        $user = User::where('email', 'pengantin@maunikah.test')->firstOrFail();
        $response = $this->actingAs($user)->get(route('pengantin.documents.download', 999999));
        $response->assertStatus(404);
    }

    public function test_deleting_document_reverts_submitted_application_status_to_draft(): void
    {
        $user = User::where('email', 'pengantin@maunikah.test')->firstOrFail();
        $profile = $user->coupleProfile;
        $app = $profile->applications()->latest()->first();

        $app->update(['status' => 'submitted']);
        $req = MarriageRequirement::firstOrFail();

        $storedPath = 'private/documents/' . $app->id . '/test_doc_revert.pdf';
        Storage::put($storedPath, 'Content');

        $doc = ApplicationDocument::create([
            'marriage_application_id' => $app->id,
            'requirement_id' => $req->id,
            'file_path' => $storedPath,
            'original_name' => 'Dokumen_Revert.pdf',
            'file_size' => 1024,
            'mime_type' => 'application/pdf',
            'status' => 'pending',
        ]);

        $this->actingAs($user)->delete(route('pengantin.documents.delete', $doc->id));

        $this->assertEquals('draft', $app->fresh()->status);
    }

    public function test_checklist_page_renders_delete_button_and_modal_for_uploaded_documents(): void
    {
        $user = User::where('email', 'pengantin@maunikah.test')->firstOrFail();
        $profile = $user->coupleProfile;
        $app = $profile->applications()->latest()->first();
        $req = MarriageRequirement::firstOrFail();

        $storedPath = 'private/documents/' . $app->id . '/test_view_doc.pdf';
        Storage::put($storedPath, 'View Content');

        $doc = ApplicationDocument::create([
            'marriage_application_id' => $app->id,
            'requirement_id' => $req->id,
            'file_path' => $storedPath,
            'original_name' => 'Dokumen_Tampil.pdf',
            'file_size' => 1024,
            'mime_type' => 'application/pdf',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('pengantin.documents'));
        $response->assertStatus(200);

        // Check for 4 stats cards labels
        $response->assertSee('Terverifikasi');
        $response->assertSee('Menunggu Pemeriksaan');
        $response->assertSee('Belum Diunggah');
        $response->assertSee('Total Dokumen');

        // Check for 4 action buttons
        $response->assertSee('Lihat');
        $response->assertSee('Unduh');
        $response->assertSee('Ganti File');
        $response->assertSee('Hapus');

        // Check for delete confirmation modal text
        $response->assertSee('Hapus Dokumen Ini?');
        $response->assertSee('Dokumen yang dihapus tidak dapat dikembalikan.');

        // Clean up
        $doc->delete();
        Storage::delete($storedPath);
    }
}
