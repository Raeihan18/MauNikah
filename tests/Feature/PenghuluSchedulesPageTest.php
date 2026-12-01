<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\CoupleProfile;
use App\Models\MarriageApplication;
use App\Models\MarriageSchedule;
use App\Models\Notification;
use App\Models\Officiant;
use App\Models\OfficiantAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PenghuluSchedulesPageTest extends TestCase
{
    use DatabaseTransactions;

    protected User $penghuluUser;
    protected Officiant $officiant;
    protected User $adminUser;

    protected OfficiantAssignment $assignedTask;
    protected OfficiantAssignment $acceptedTask;
    protected OfficiantAssignment $completedTask;

    protected function setUp(): void
    {
        parent::setUp();

        $this->penghuluUser = User::where('email', 'penghulu@maunikah.test')->firstOrFail();
        $this->officiant = Officiant::where('user_id', $this->penghuluUser->id)->firstOrFail();
        $this->adminUser = User::where('email', 'admin@maunikah.test')->firstOrFail();

        $groomUser = User::where('email', 'pengantin@maunikah.test')->firstOrFail();
        $profile = $groomUser->coupleProfile;

        // Clean slate of schedules for this test couple or create distinct test apps
        $app1 = MarriageApplication::create([
            'application_number' => 'MN-PGH-001',
            'couple_profile_id' => $profile->id,
            'status' => 'scheduled',
            'dowry_description' => 'Seperangkat Alat Sholat & Emas 5 Gram',
            'contract_language' => 'Indonesia',
            'venue_type' => 'di_kua',
            'proposed_date' => now()->addDays(10)->toDateString(),
            'proposed_time' => '09:00:00',
        ]);
        $sched1 = MarriageSchedule::create([
            'marriage_application_id' => $app1->id,
            'scheduled_date' => '2026-12-20',
            'scheduled_time' => '09:00:00',
            'location_name' => 'Balai Nikah KUA Satu',
            'location_address' => 'Jl. Merdeka No. 10',
            'status' => 'scheduled',
            'admin_id' => $this->adminUser->id,
        ]);
        $this->assignedTask = OfficiantAssignment::create([
            'marriage_schedule_id' => $sched1->id,
            'officiant_id' => $this->officiant->id,
            'status' => 'assigned',
            'assigned_at' => now(),
        ]);

        // Create second couple profile for distinct search testing
        $user2 = User::factory()->create(['is_active' => true]);
        $user2->assignRole('calon_pengantin');
        $profile2 = CoupleProfile::create([
            'user_id' => $user2->id,
            'groom_nik' => '3201010101990001',
            'groom_name' => 'Ahmad Fadhil Ramadhan',
            'groom_birth_place' => 'Jakarta',
            'groom_birth_date' => '1999-01-01',
            'groom_marital_status' => 'jejaka',
            'groom_job' => 'Dosen',
            'groom_address' => 'Jl. Kebangsaan No. 5',
            'bride_nik' => '3201010202000002',
            'bride_name' => 'Zahra Aulia Putri',
            'bride_birth_place' => 'Bandung',
            'bride_birth_date' => '2000-02-02',
            'bride_marital_status' => 'perawan',
            'bride_job' => 'Dokter',
            'bride_address' => 'Jl. Cendekia No. 8',
            'guardian_type' => 'nasab',
            'guardian_name' => 'H. Mansyur',
        ]);

        $app2 = MarriageApplication::create([
            'application_number' => 'MN-PGH-002',
            'couple_profile_id' => $profile2->id,
            'status' => 'scheduled',
            'dowry_description' => 'Logam Mulia 15 Gram',
            'contract_language' => 'Arab',
            'venue_type' => 'luar_kua',
            'proposed_date' => '2026-12-25',
            'proposed_time' => '10:30:00',
        ]);
        $sched2 = MarriageSchedule::create([
            'marriage_application_id' => $app2->id,
            'scheduled_date' => '2026-12-25',
            'scheduled_time' => '10:30:00',
            'location_name' => 'Masjid Agung Al-Falah',
            'location_address' => 'Jl. Asia Afrika No. 88',
            'status' => 'scheduled',
            'admin_id' => $this->adminUser->id,
        ]);
        $this->acceptedTask = OfficiantAssignment::create([
            'marriage_schedule_id' => $sched2->id,
            'officiant_id' => $this->officiant->id,
            'status' => 'accepted',
            'assigned_at' => now(),
            'responded_at' => now(),
        ]);

        // Third task: Completed
        $app3 = MarriageApplication::create([
            'application_number' => 'MN-PGH-003',
            'couple_profile_id' => $profile2->id,
            'status' => 'completed',
            'dowry_description' => 'Uang Tunai Rp 2.000.000',
            'contract_language' => 'Indonesia',
            'venue_type' => 'di_kua',
            'proposed_date' => '2026-11-10',
            'proposed_time' => '08:00:00',
        ]);
        $sched3 = MarriageSchedule::create([
            'marriage_application_id' => $app3->id,
            'scheduled_date' => '2026-11-10',
            'scheduled_time' => '08:00:00',
            'location_name' => 'KUA Kecamatan Tiga',
            'location_address' => 'Jl. Pelajar No. 3',
            'status' => 'completed',
            'admin_id' => $this->adminUser->id,
        ]);
        $this->completedTask = OfficiantAssignment::create([
            'marriage_schedule_id' => $sched3->id,
            'officiant_id' => $this->officiant->id,
            'status' => 'completed',
            'field_notes' => 'Akad nikah berlangsung khidmat dan sah.',
            'assigned_at' => now()->subDays(10),
            'responded_at' => now()->subDays(9),
        ]);
    }

    public function test_status_filter_tabs_work_correctly_with_ambiguous_join_fixed(): void
    {
        // 1. Klik Semua -> all 3 tasks appear
        $resAll = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules'));
        $resAll->assertOk();
        $resAll->assertSee('Jadwal Penugasan Akad Nikah');
        $resAll->assertSee('Semua Agenda');
        $resAll->assertSee($this->officiant->nip);
        $resAll->assertSee('Cari');
        $resAll->assertSee('Reset');
        $resAll->assertSee('MN-PGH-001');
        $resAll->assertSee('MN-PGH-002');
        $resAll->assertSee('MN-PGH-003');

        // 2. Klik Perlu Konfirmasi -> only MN-PGH-001
        $resAssigned = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules', ['status' => 'assigned']));
        $resAssigned->assertOk();
        $resAssigned->assertSee('MN-PGH-001');
        $resAssigned->assertDontSee('MN-PGH-002');
        $resAssigned->assertDontSee('MN-PGH-003');

        // 3. Klik Diterima -> only MN-PGH-002
        $resAccepted = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules', ['status' => 'accepted']));
        $resAccepted->assertOk();
        $resAccepted->assertSee('MN-PGH-002');
        $resAccepted->assertDontSee('MN-PGH-001');
        $resAccepted->assertDontSee('MN-PGH-003');

        // 4. Klik Terlaksana -> only MN-PGH-003
        $resCompleted = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules', ['status' => 'completed']));
        $resCompleted->assertOk();
        $resCompleted->assertSee('MN-PGH-003');
        $resCompleted->assertDontSee('MN-PGH-001');
        $resCompleted->assertDontSee('MN-PGH-002');
    }

    public function test_search_by_registration_number_couple_name_date_and_combined(): void
    {
        // 5. Pencarian berdasarkan nomor registrasi
        $resReg = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules', ['q' => 'MN-PGH-002']));
        $resReg->assertOk();
        $resReg->assertSee('MN-PGH-002');
        $resReg->assertSee('Ahmad Fadhil Ramadhan');
        $resReg->assertDontSee('MN-PGH-001');

        // 6. Pencarian berdasarkan nama mempelai
        $resName = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules', ['q' => 'Zahra Aulia']));
        $resName->assertOk();
        $resName->assertSee('MN-PGH-002');
        $resName->assertSee('MN-PGH-003');
        $resName->assertDontSee('MN-PGH-001');

        // 7. Pencarian berdasarkan tanggal akad
        $resDate = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules', ['date' => '2026-12-20']));
        $resDate->assertOk();
        $resDate->assertSee('MN-PGH-001');
        $resDate->assertDontSee('MN-PGH-002');

        // 8. Kombinasi pencarian dan status
        $resCombo = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules', [
            'q' => 'Zahra Aulia',
            'status' => 'completed',
        ]));
        $resCombo->assertOk();
        $resCombo->assertSee('MN-PGH-003');
        $resCombo->assertDontSee('MN-PGH-002');

        // Empty state check when combination matches nothing
        $resEmpty = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules', [
            'q' => 'Zahra Aulia',
            'status' => 'assigned',
        ]));
        $resEmpty->assertOk();
        $resEmpty->assertSee('Tidak Ada Agenda Penugasan');
    }

    public function test_detail_page_displays_all_sections_and_enforces_action_rules(): void
    {
        // 10. Tombol Detail menampilkan A, B, C, D, E lengkap
        $resDetail = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules.show', $this->acceptedTask->id));
        $resDetail->assertOk();
        $resDetail->assertSee('A. Informasi Pengajuan');
        $resDetail->assertSee('MN-PGH-002');
        $resDetail->assertSee('Data Calon Suami');
        $resDetail->assertSee('Ahmad Fadhil Ramadhan');
        $resDetail->assertSee('3201010101990001');
        $resDetail->assertSee('Data Calon Istri');
        $resDetail->assertSee('Zahra Aulia Putri');
        $resDetail->assertSee('D. Informasi Pelaksanaan Akad Nikah');
        $resDetail->assertSee('Masjid Agung Al-Falah');
        $resDetail->assertSee('Logam Mulia 15 Gram');
        $resDetail->assertSee('E. Informasi Penugasan Penghulu');
        $resDetail->assertSee($this->officiant->nip);

        // Ensure an assigned (unconfirmed) task cannot be prematurely marked completed
        $prematureRes = $this->actingAs($this->penghuluUser)->post(route('penghulu.schedules.execution', $this->assignedTask->id), [
            'execution_status' => 'completed',
            'field_notes' => 'Trying premature completion',
        ]);
        $prematureRes->assertSessionHas('error');
        $this->assertEquals('assigned', $this->assignedTask->fresh()->status);

        // 11. Penghulu menolak penugasan -> wajib alasan & Admin KUA ternotifikasi
        $declineFail = $this->actingAs($this->penghuluUser)->post(route('penghulu.schedules.confirm', $this->assignedTask->id), [
            'status' => 'declined',
            'decline_reason' => '',
        ]);
        $declineFail->assertSessionHasErrors('decline_reason');

        $declineSuccess = $this->actingAs($this->penghuluUser)->post(route('penghulu.schedules.confirm', $this->assignedTask->id), [
            'status' => 'declined',
            'decline_reason' => 'Sedang bertugas di kecamatan lain pada jam yang sama.',
        ]);
        $declineSuccess->assertSessionHas('success');
        $this->assertEquals('declined', $this->assignedTask->fresh()->status);

        // Verify Admin KUA received notification for reassignment
        $adminNotif = Notification::where('user_id', $this->adminUser->id)
            ->where('title', 'like', '%MN-PGH-001%')
            ->latest()
            ->first();
        $this->assertNotNull($adminNotif);
        $this->assertStringContainsString('MENOLAK PENUGASAN', $adminNotif->message);

        // Verify ActivityLog recorded
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->penghuluUser->id,
            'action' => 'CONFIRM_ASSIGNMENT',
            'module' => 'PENGHULU',
        ]);

        // 12. Security: another penghulu cannot access this penghulu's assignment
        $otherPenghulu = User::factory()->create(['is_active' => true]);
        $otherPenghulu->assignRole('penghulu');
        $otherPenghulu->refresh();
        Officiant::create([
            'user_id' => $otherPenghulu->id,
            'nip' => '198801012015011999',
            'assigned_kua' => 'KUA Lain',
            'is_available' => true,
        ]);

        $unauthRes = $this->actingAs($otherPenghulu)->get(route('penghulu.schedules.show', $this->acceptedTask->id));
        $unauthRes->assertStatus(404);
    }

    public function test_topbar_renders_real_notifications_and_marks_read_across_roles(): void
    {
        // Clear existing notifications for Penghulu user inside transaction
        Notification::where('user_id', $this->penghuluUser->id)->delete();

        Notification::create([
            'user_id' => $this->penghuluUser->id,
            'title' => 'Tugas Baru MN-PGH-001',
            'message' => 'Anda ditugaskan memimpin akad nikah.',
            'type' => 'info',
            'action_url' => route('penghulu.schedules'),
            'is_read' => false,
        ]);

        $res = $this->actingAs($this->penghuluUser)->get(route('penghulu.schedules'));
        $res->assertOk();
        $res->assertSee('Tugas Baru MN-PGH-001');
        $res->assertSee('1 pemberitahuan belum dibaca');
        $res->assertDontSee('Pendaftaran Nikah Baru Masuk'); // No static admin dummy notification

        // Mark read via endpoint
        $markRes = $this->actingAs($this->penghuluUser)->post(route('notifications.mark_read'));
        $markRes->assertRedirect();

        $this->assertEquals(0, Notification::where('user_id', $this->penghuluUser->id)->where('is_read', false)->count());
    }

    public function test_penghulu_profile_page_renders_and_updates_availability_and_contact(): void
    {
        $res = $this->actingAs($this->penghuluUser)->get(route('penghulu.profile'));
        $res->assertOk();
        $res->assertSee('Profil &amp; Ketersediaan Tugas Penghulu', false);
        $res->assertSee($this->officiant->nip);
        $res->assertSee('helpCenterModal');

        $post = $this->actingAs($this->penghuluUser)->post(route('penghulu.profile.update'), [
            'name' => 'H. Ahmad Penghulu Updated',
            'phone_number' => '081299998888',
            'specialization' => 'Bahasa Indonesia, Arab, Inggris',
            'is_available' => '0',
        ]);
        $post->assertRedirect();

        $this->penghuluUser->refresh();
        $this->officiant->refresh();
        $this->assertEquals('H. Ahmad Penghulu Updated', $this->penghuluUser->name);
        $this->assertEquals('081299998888', $this->penghuluUser->phone_number);
        $this->assertEquals('Bahasa Indonesia, Arab, Inggris', $this->officiant->specialization);
        $this->assertFalse((bool) $this->officiant->is_available);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->penghuluUser->id,
            'action' => 'UPDATE_PROFILE',
            'module' => 'PENGHULU',
        ]);
    }

    public function test_penghulu_reports_page_renders_and_filters_by_date_range(): void
    {
        $res = $this->actingAs($this->penghuluUser)->get(route('penghulu.reports'));
        $res->assertOk();
        $res->assertSee('Rekapitulasi Tugas Memimpin Akad Nikah');
        $res->assertSee($this->officiant->nip);

        $filtered = $this->actingAs($this->penghuluUser)->get(route('penghulu.reports', [
            'start_date' => now()->subMonth()->format('Y-m-d'),
            'end_date' => now()->addMonth()->format('Y-m-d'),
        ]));
        $filtered->assertOk();
    }

    public function test_global_notifications_archive_and_unread_filter_work_across_roles(): void
    {
        Notification::where('user_id', $this->penghuluUser->id)->delete();

        Notification::create([
            'user_id' => $this->penghuluUser->id,
            'title' => 'Notif Belum Dibaca',
            'message' => 'Harus muncul di filter unread.',
            'type' => 'warning',
            'action_url' => route('penghulu.schedules'),
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $this->penghuluUser->id,
            'title' => 'Notif Sudah Dibaca',
            'message' => 'Tidak muncul saat filter unread aktif.',
            'type' => 'info',
            'is_read' => true,
        ]);

        $allRes = $this->actingAs($this->penghuluUser)->get(route('notifications.index'));
        $allRes->assertOk();
        $allRes->assertViewHas('notifications', fn ($p) => $p->total() === 2);
        $allRes->assertSee('Notif Belum Dibaca');
        $allRes->assertSee('Notif Sudah Dibaca');

        $unreadRes = $this->actingAs($this->penghuluUser)->get(route('notifications.index', ['filter' => 'unread']));
        $unreadRes->assertOk();
        $unreadRes->assertViewHas('notifications', fn ($p) => $p->total() === 1 && $p->first()->title === 'Notif Belum Dibaca');
        $unreadRes->assertSee('Notif Belum Dibaca');
    }

    public function test_unified_admin_and_superadmin_pages_render_without_errors(): void
    {
        $superAdminUser = User::whereHas('roles', fn ($q) => $q->where('name', 'super_admin'))->firstOrFail();

        $this->actingAs($this->adminUser)->get(route('admin.dashboard'))->assertOk()->assertSee('table-mn-emerald');
        $this->actingAs($this->adminUser)->get(route('admin.reports'))->assertOk()->assertSee('table-mn-emerald');
        $this->actingAs($this->adminUser)->get(route('notifications.index'))->assertOk();

        $this->actingAs($superAdminUser)->get(route('superadmin.logs'))->assertOk()->assertSee('table-mn-emerald');
        $this->actingAs($superAdminUser)->get(route('superadmin.logs', ['module' => 'PENGHULU', 'q' => 'UPDATE']))->assertOk();
        $this->actingAs($superAdminUser)->get(route('superadmin.themes'))->assertOk()->assertSee('table-mn-emerald');
    }
}
