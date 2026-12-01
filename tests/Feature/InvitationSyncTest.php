<?php

namespace Tests\Feature;

use App\Models\CoupleProfile;
use App\Models\InvitationAlbum;
use App\Models\InvitationPhoto;
use App\Models\InvitationWish;
use App\Models\MarriageApplication;
use App\Models\MarriageSchedule;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use App\Models\WeddingTheme;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvitationSyncTest extends TestCase
{
    use DatabaseTransactions;

    protected User $user;
    protected CoupleProfile $profile;
    protected WeddingInvitation $invitation;
    protected WeddingTheme $theme;

    protected function setUp(): void
    {
        parent::setUp();

        // Ensure role exists
        Role::firstOrCreate(['name' => 'calon_pengantin'], [
            'display_name' => 'Calon Pengantin',
            'description' => 'Calon pengantin'
        ]);

        $this->user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);
        $this->user->assignRole('calon_pengantin');

        $this->theme = WeddingTheme::firstOrCreate(['slug' => 'royal-gold'], [
            'name' => 'Royal Champagne Gold',
            'blade_view' => 'invitations.themes.royal_gold',
            'color_palette' => ['primary' => '#064E3B', 'accent' => '#D6A441', 'bg' => '#FAF6F0'],
            'is_active' => true,
        ]);

        $this->profile = CoupleProfile::create([
            'user_id' => $this->user->id,
            'groom_nik' => '320112' . rand(1000000000, 9999999999),
            'groom_name' => 'Dimas Anggara, S.T',
            'groom_nickname' => 'Dimas',
            'groom_birth_place' => 'Jakarta',
            'groom_birth_date' => '1996-04-10',
            'groom_marital_status' => 'jejaka',
            'groom_job' => 'Arsitek',
            'groom_address' => 'Jl. Tebet Mas No. 5',
            'groom_father_name' => 'Bambang Anggara',
            'groom_mother_name' => 'Susilowati',
            'groom_child_order' => 'Putra pertama',
            'bride_nik' => '320112' . rand(1000000000, 9999999999),
            'bride_name' => 'Nadine Chandrawinata, S.I.Kom',
            'bride_nickname' => 'Nadine',
            'bride_birth_place' => 'Bandung',
            'bride_birth_date' => '1998-07-15',
            'bride_marital_status' => 'perawan',
            'bride_job' => 'Presenter',
            'bride_address' => 'Jl. Riau No. 20',
            'bride_father_name' => 'Andy Chandrawinata',
            'bride_mother_name' => 'Elvira Chandrawinata',
            'bride_child_order' => 'Putri bungsu',
            'guardian_type' => 'nasab',
            'guardian_name' => 'Andy Chandrawinata',
        ]);

        $uniqueSlug = 'dimas-nadine-' . uniqid();

        $this->invitation = WeddingInvitation::create([
            'couple_profile_id' => $this->profile->id,
            'wedding_theme_id' => $this->theme->id,
            'slug' => $uniqueSlug,
            'subdomain' => $uniqueSlug,
            'groom_nickname' => 'Dimas',
            'bride_nickname' => 'Nadine',
            'quote_title' => 'QS. Ar-Rum: 21',
            'quote_body' => 'Dan di antara tanda-tanda kebesaran-Nya...',
            'enable_rsvp' => true,
            'is_published' => true,
        ]);
    }

    public function test_invitation_automatically_syncs_names_and_parents_from_couple_profile(): void
    {
        // Assert initial dynamic resolution
        $this->assertEquals('Dimas Anggara, S.T', $this->invitation->groom_name);
        $this->assertEquals('Nadine Chandrawinata, S.I.Kom', $this->invitation->bride_name);
        $this->assertEquals('Dimas', $this->invitation->groom_nickname);
        $this->assertEquals('Nadine', $this->invitation->bride_nickname);
        $this->assertEquals('Putra pertama dari Bpk. Bambang Anggara & Ibu Susilowati', $this->invitation->groom_parents);
        $this->assertEquals('Putri bungsu dari Bpk. Andy Chandrawinata & Ibu Elvira Chandrawinata', $this->invitation->bride_parents);

        // Update profile in database directly (simulating user editing "Data Kedua Mempelai")
        $this->profile->update([
            'groom_name' => 'Dimas Anggara Pratama, M.T',
            'groom_nickname' => 'Dimi',
            'groom_father_name' => 'Dr. Bambang Anggara',
            'groom_mother_name' => 'Dra. Susilowati',
            'groom_child_order' => 'Putra sulung',
            'bride_name' => 'Nadine Chandrawinata Putri, M.Si',
            'bride_nickname' => 'Nadin',
            'bride_father_name' => 'Prof. Andy Chandrawinata',
            'bride_mother_name' => 'Hj. Elvira Chandrawinata',
            'bride_child_order' => 'Putri kedua',
        ]);

        // Refresh invitation and verify automatic synchronization without editing invitation record
        $this->invitation->refresh();
        $this->assertEquals('Dimas Anggara Pratama, M.T', $this->invitation->groom_name);
        $this->assertEquals('Dimi', $this->invitation->groom_nickname);
        $this->assertEquals('Putra sulung dari Bpk. Dr. Bambang Anggara & Ibu Dra. Susilowati', $this->invitation->groom_parents);

        $this->assertEquals('Nadine Chandrawinata Putri, M.Si', $this->invitation->bride_name);
        $this->assertEquals('Nadin', $this->invitation->bride_nickname);
        $this->assertEquals('Putri kedua dari Bpk. Prof. Andy Chandrawinata & Ibu Hj. Elvira Chandrawinata', $this->invitation->bride_parents);
    }

    public function test_invitation_resolves_akad_from_marriage_application_and_schedule(): void
    {
        // 1. When only application exists
        $app = MarriageApplication::create([
            'application_number' => 'MN-TEST-' . uniqid(),
            'couple_profile_id' => $this->profile->id,
            'application_type' => 'reguler',
            'dowry_description' => 'Emas 10 gram',
            'contract_language' => 'Indonesia',
            'venue_type' => 'di_kua',
            'proposed_date' => '2026-12-15',
            'proposed_time' => '10:00:00',
            'status' => 'submitted',
        ]);

        $this->invitation->refresh();
        $resolvedAkad = $this->invitation->resolved_akad;
        $this->assertStringContainsString('Balai Nikah Kantor Urusan Agama', $resolvedAkad['location']);
        $this->assertEquals('10:00 WIB', $resolvedAkad['time']);

        // 2. When official schedule is confirmed by Admin KUA
        MarriageSchedule::create([
            'marriage_application_id' => $app->id,
            'scheduled_date' => '2026-12-15',
            'scheduled_time' => '10:00:00',
            'location_name' => 'Masjid Istiqlal Jakarta',
            'location_address' => 'Jl. Taman Wijaya Kusuma, Jakarta Pusat',
            'status' => 'scheduled',
            'admin_id' => $this->user->id,
        ]);

        $this->invitation->refresh();
        $resolvedAkadWithSchedule = $this->invitation->resolved_akad;
        $this->assertEquals('Masjid Istiqlal Jakarta', $resolvedAkadWithSchedule['location']);
        $this->assertEquals('Jl. Taman Wijaya Kusuma, Jakarta Pusat', $resolvedAkadWithSchedule['address']);
    }

    public function test_public_invitation_renders_with_personalized_to_parameter_at_both_routes(): void
    {
        // Route /i/{slug}?to=Rehan%20%26%20Anshori
        $responseShort = $this->get('/i/' . $this->invitation->slug . '?to=Rehan%20%26%20Anshori');
        $responseShort->assertStatus(200);
        $responseShort->assertSee('Rehan &amp; Anshori', false);
        $responseShort->assertSee($this->invitation->groom_name);
        $responseShort->assertSee($this->invitation->bride_name);
        $responseShort->assertSee('Buka Undangan');

        // Route /undangan/{slug}?to=Keluarga%20Besar%20Hendra
        $responseStandard = $this->get('/undangan/' . $this->invitation->slug . '?to=Keluarga%20Besar%20Hendra');
        $responseStandard->assertStatus(200);
        $responseStandard->assertSee('Keluarga Besar Hendra', false);
    }

    public function test_guest_can_submit_rsvp_wish(): void
    {
        $response = $this->post(route('invitation.wish', $this->invitation->slug), [
            'guest_name' => 'Budi Santoso',
            'attendance_status' => 'hadir',
            'pax' => 2,
            'message' => 'Barakallahu lakuma wa baraka alaikuma wa jamaa bainakuma fii khoir. Selamat menempuh hidup baru!',
        ]);

        $response->assertSessionHas('wish_success');

        $this->assertDatabaseHas('invitation_wishes', [
            'wedding_invitation_id' => $this->invitation->id,
            'guest_name' => 'Budi Santoso',
            'attendance_status' => 'hadir',
            'pax' => 2,
        ]);
    }

    public function test_bride_groom_can_manage_multiple_photo_albums(): void
    {
        $this->user->refresh();
        $this->actingAs($this->user);
        Storage::fake('public');

        // 1. Create a new album
        $responseAlbum = $this->from(route('pengantin.invitation'))->post(route('pengantin.invitation.album.store'), [
            'title' => 'Sesi Foto Bromo',
            'category' => 'prewedding',
            'description' => 'Foto sunrise di Gunung Bromo',
        ]);
        $responseAlbum->assertSessionHas('success');

        $album = InvitationAlbum::where('title', 'Sesi Foto Bromo')->first();
        $this->assertNotNull($album);
        $this->assertEquals('prewedding', $album->category);

        // 2. Upload photo to album
        $fakeFile = UploadedFile::fake()->image('bromo.jpg', 800, 600);
        $responseUpload = $this->from(route('pengantin.invitation'))->post(route('pengantin.invitation.album.upload'), [
            'album_id' => $album->id,
            'photos' => [$fakeFile],
            'caption' => 'Sunrise Bromo',
        ]);
        $responseUpload->assertSessionHas('success');

        $photo = InvitationPhoto::where('invitation_album_id', $album->id)->first();
        $this->assertNotNull($photo);
        $this->assertEquals('Sunrise Bromo', $photo->caption);

        // 3. Set photo as album cover
        $responseCover = $this->from(route('pengantin.invitation'))->post(route('pengantin.invitation.photo.cover', $photo->id));
        $responseCover->assertSessionHas('success');
        $album->refresh();
        $this->assertEquals($photo->id, $album->cover_photo_id);

        // 4. Delete photo
        $responseDelPhoto = $this->from(route('pengantin.invitation'))->delete(route('pengantin.invitation.photo.delete', $photo->id));
        $responseDelPhoto->assertSessionHas('success');
        $this->assertDatabaseMissing('invitation_photos', ['id' => $photo->id]);

        // 5. Delete album
        $responseDelAlbum = $this->from(route('pengantin.invitation'))->delete(route('pengantin.invitation.album.delete', $album->id));
        $responseDelAlbum->assertSessionHas('success');
        $this->assertDatabaseMissing('invitation_albums', ['id' => $album->id]);
    }

    public function test_invitation_builder_displays_prewedding_collection_and_no_lamaran_album(): void
    {
        $this->user->refresh();
        $response = $this->actingAs($this->user)->get(route('pengantin.invitation'));
        $response->assertStatus(200);
        $response->assertSee('Prewedding Collection');
        $response->assertDontSee('Momen Lamaran &amp; Tunangan', false);
        $response->assertDontSee('Momen Lamaran & Tunangan', false);
    }
}
