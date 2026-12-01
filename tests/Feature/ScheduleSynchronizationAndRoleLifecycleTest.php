<?php

namespace Tests\Feature;

use App\Models\DocumentVerification;
use App\Models\MarriageApplication;
use App\Models\MarriageSchedule;
use App\Models\Notification;
use App\Models\Officiant;
use App\Models\OfficiantAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ScheduleSynchronizationAndRoleLifecycleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::rollBack();
        parent::tearDown();
    }

    public function test_complete_marriage_schedule_and_role_lifecycle(): void
    {
        // 1. Identify users for each role
        $groomUser = User::where('email', 'pengantin@maunikah.test')->firstOrFail();
        $verifierUser = User::where('email', 'verifikator@maunikah.test')->firstOrFail();
        $adminUser = User::where('email', 'admin@maunikah.test')->firstOrFail();
        $penghuluUser = User::where('email', 'penghulu@maunikah.test')->firstOrFail();
        $superAdminUser = User::where('email', 'superadmin@maunikah.test')->firstOrFail();

        $officiant = Officiant::where('user_id', $penghuluUser->id)->firstOrFail();

        // 2. Target application: MN-202611-0001
        $application = MarriageApplication::where('application_number', 'MN-202611-0001')
            ->with(['coupleProfile', 'documents.requirement'])
            ->firstOrFail();

        $this->assertEquals('MN-202611-0001', $application->application_number);
        $this->assertEquals('Muhammad Raeihan Nur', $application->coupleProfile->groom_name);
        $this->assertEquals('Siti Anisa Rahmawati', $application->coupleProfile->bride_name);

        // -------------------------------------------------------------
        // TAHAP 1 & 2: VERIFIKATOR MEMERIKSA & MEMVALIDASI SELURUH BERKAS
        // -------------------------------------------------------------
        foreach ($application->documents as $doc) {
            $this->actingAs($verifierUser)->post(route('verifikator.applications.verify', $application->id), [
                'document_id' => $doc->id,
                'decision' => 'approved',
                'notes' => 'Dokumen asli sesuai ketentuan KUA.',
            ]);
        }

        $application->refresh();
        $this->assertEquals('verified', $application->status);

        // Pastikan Admin KUA menerima notifikasi berkas tervalidasi siap diproses
        $adminNotif = Notification::where('user_id', $adminUser->id)
            ->where('title', 'like', "%{$application->application_number}%")
            ->latest()
            ->first();
        $this->assertNotNull($adminNotif, 'Admin KUA harus menerima notifikasi pengajuan tervalidasi siap dijadwalkan.');
        $this->assertStringContainsString('MN-202611-0001', $adminNotif->message);

        // -------------------------------------------------------------
        // TAHAP 3: ADMIN KUA MEMERIKSA ANTREAN & MENETAPKAN JADWAL
        // -------------------------------------------------------------
        // 3a. Admin KUA melihat daftar pengajuan tervalidasi yang siap dijadwalkan
        $adminSchedulesView = $this->actingAs($adminUser)->get(route('admin.schedules'));
        $adminSchedulesView->assertOk();
        $adminSchedulesView->assertSee('MN-202611-0001');
        $adminSchedulesView->assertSee('Muhammad Raeihan Nur');
        $adminSchedulesView->assertSee('Siti Anisa Rahmawati');

        // 3b. Test validasi benturan jadwal (Conflict Check)
        // Pertama, buat jadwal sementara untuk penghulu pada tanggal dan jam tertentu
        $testDate = Carbon::now()->addDays(14)->format('Y-m-d');
        $testTime = '09:00';

        // Buat penetapan jadwal pertama
        $storeResponse = $this->actingAs($adminUser)->post(route('admin.schedules.store'), [
            'marriage_application_id' => $application->id,
            'officiant_id' => $officiant->id,
            'scheduled_date' => $testDate,
            'scheduled_time' => $testTime,
            'location_name' => 'Balai Nikah KUA Kecamatan',
            'location_address' => 'Jl. KUA Resmi No. 1, Kota Bandung',
        ]);
        $storeResponse->assertRedirect();
        $storeResponse->assertSessionHas('success');

        // Pastikan data jadwal tersimpan di tabel marriage_schedules dengan nomor registrasi yang sama
        $application->refresh();
        $schedule = MarriageSchedule::where('marriage_application_id', $application->id)->first();
        $this->assertNotNull($schedule, 'Jadwal nikah harus tersimpan di tabel marriage_schedules.');
        $this->assertEquals($testDate, $schedule->scheduled_date->format('Y-m-d'));
        $this->assertEquals('scheduled', $schedule->status);
        $this->assertEquals('scheduled', $application->status);

        // Pastikan penugasan penghulu tersimpan di tabel officiant_assignments
        $assignment = OfficiantAssignment::where('marriage_schedule_id', $schedule->id)->first();
        $this->assertNotNull($assignment, 'Penugasan penghulu harus tersimpan di tabel officiant_assignments.');
        $this->assertEquals($officiant->id, $assignment->officiant_id);
        $this->assertEquals('assigned', $assignment->status);

        // Pastikan TIDAK ADA DUPLIKASI JADWAL untuk pengajuan yang sama
        $scheduleCount = MarriageSchedule::where('marriage_application_id', $application->id)->count();
        $this->assertEquals(1, $scheduleCount, 'Satu pengajuan hanya boleh memiliki satu jadwal utama (No Duplicate Schedules).');

        // 3c. Test conflict rejection: coba tugaskan penghulu yang sama pada tanggal yang sama dengan selisih waktu 30 menit (< 90 menit)
        // Buat pengajuan dummy untuk menguji penolakan benturan jadwal
        $conflictApp = MarriageApplication::create([
            'application_number' => 'MN-TEST-CONFLICT',
            'couple_profile_id' => $application->couple_profile_id,
            'status' => 'verified',
            'proposed_date' => $testDate,
            'proposed_time' => '09:30',
            'dowry_description' => 'Emas 10 gram',
            'dowry_nominal' => 10000000,
            'contract_language' => 'Indonesia',
            'venue_type' => 'luar_kua',
            'venue_address' => 'Masjid Raya Bandung',
        ]);

        $conflictResponse = $this->actingAs($adminUser)->post(route('admin.schedules.store'), [
            'marriage_application_id' => $conflictApp->id,
            'officiant_id' => $officiant->id,
            'scheduled_date' => $testDate,
            'scheduled_time' => '09:30', // Selisih hanya 30 menit dari 09:00 -> bentrok!
            'location_name' => 'Masjid Raya',
            'location_address' => 'Jl. Alun-alun No. 5',
        ]);
        $conflictResponse->assertSessionHasErrors('officiant_id');

        // Hapus test dummy conflict app agar tidak mengganggu profile target
        $conflictApp->delete();

        // -------------------------------------------------------------
        // TAHAP 4: NOTIFIKASI OTOMATIS KE PENGHULU & CALON PENGANTIN
        // -------------------------------------------------------------
        $officiantNotif = Notification::where('user_id', $penghuluUser->id)
            ->where('title', 'like', '%Akad Nikah%')
            ->latest()
            ->first();
        $this->assertNotNull($officiantNotif, 'Penghulu harus menerima notifikasi tugas akad nikah baru.');
        $this->assertStringContainsString('Muhammad Raeihan Nur', $officiantNotif->message);

        $coupleNotif = Notification::where('user_id', $groomUser->id)
            ->where('title', 'like', '%Jadwal Akad Nikah%')
            ->latest()
            ->first();
        $this->assertNotNull($coupleNotif, 'Calon Pengantin harus menerima notifikasi penetapan jadwal.');

        // -------------------------------------------------------------
        // TAHAP 5: PENGHULU MEMERIKSA JADWAL & KONFIRMASI KESIAPAN
        // -------------------------------------------------------------
        $penghuluDashboard = $this->actingAs($penghuluUser)->get(route('penghulu.dashboard'));
        $penghuluDashboard->assertOk();
        $penghuluDashboard->assertSee('MN-202611-0001');
        $penghuluDashboard->assertSee('Muhammad Raeihan Nur');

        $penghuluScheduleShow = $this->actingAs($penghuluUser)->get(route('penghulu.schedules.show', $assignment->id));
        $penghuluScheduleShow->assertOk();
        $penghuluScheduleShow->assertSee('Muhammad Raeihan Nur');
        $penghuluScheduleShow->assertSee('3273012511010001'); // NIK Suami
        $penghuluScheduleShow->assertSee('Siti Anisa Rahmawati');
        $penghuluScheduleShow->assertSee('3273022511030002'); // NIK Istri

        // Penghulu mengonfirmasi kesediaan tugas (status: accepted / ready)
        $confirmResponse = $this->actingAs($penghuluUser)->post(route('penghulu.schedules.confirm', $assignment->id), [
            'status' => 'ready',
        ]);
        $confirmResponse->assertRedirect();
        $confirmResponse->assertSessionHas('success');

        $assignment->refresh();
        $this->assertEquals('ready', $assignment->status);

        // Pastikan Admin KUA menerima notifikasi konfirmasi kesiapan penghulu
        $adminConfirmNotif = Notification::where('user_id', $adminUser->id)
            ->where('title', 'like', '%Respon Penugasan%')
            ->latest()
            ->first();
        $this->assertNotNull($adminConfirmNotif, 'Admin KUA harus menerima notifikasi konfirmasi dari Penghulu.');

        // -------------------------------------------------------------
        // TAHAP 6: SUPER ADMIN MEMANTAU SINKRONISASI JADWAL
        // -------------------------------------------------------------
        $superAdminView = $this->actingAs($superAdminUser)->get(route('superadmin.dashboard'));
        $superAdminView->assertOk();
        $superAdminView->assertSee('MN-202611-0001');
        $superAdminView->assertSee('Muhammad Raeihan Nur');
        $superAdminView->assertSee('Siti Anisa Rahmawati');
        $superAdminView->assertSee($officiant->user->name);

        // -------------------------------------------------------------
        // TAHAP 7: PERUBAHAN JADWAL / RESCHEDULING OLEH ADMIN KUA
        // -------------------------------------------------------------
        $newDate = Carbon::now()->addDays(15)->format('Y-m-d');
        $updateResponse = $this->actingAs($adminUser)->post(route('admin.schedules.update', $schedule->id), [
            'officiant_id' => $officiant->id,
            'scheduled_date' => $newDate,
            'scheduled_time' => '10:00',
            'location_name' => 'Gedung Serbaguna KUA Baru',
            'location_address' => 'Jl. Terusan KUA No. 99, Bandung',
            'status' => 'rescheduled',
            'reschedule_notes' => 'Penyesuaian jam akad atas permohonan keluarga.',
        ]);
        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');

        $schedule->refresh();
        $this->assertEquals($newDate, $schedule->scheduled_date->format('Y-m-d'));
        $this->assertEquals('10:00:00', $schedule->scheduled_time);
        $this->assertEquals('rescheduled', $schedule->status);

        // Verifikasi role lain membaca jadwal terbaru:
        // Calon Pengantin melihat jadwal baru
        $pengantinDashboard = $this->actingAs($groomUser)->get(route('pengantin.dashboard'));
        $pengantinDashboard->assertOk();
        $pengantinDashboard->assertSee('Gedung Serbaguna KUA Baru');
        $pengantinDashboard->assertSee('10:00');

        // Penghulu melihat jadwal baru
        $penghuluDetailNew = $this->actingAs($penghuluUser)->get(route('penghulu.schedules.show', $assignment->id));
        $penghuluDetailNew->assertOk();
        $penghuluDetailNew->assertSee('Gedung Serbaguna KUA Baru');
        $penghuluDetailNew->assertSee('10:00');

        // -------------------------------------------------------------
        // TAHAP 8: PENGHULU MENYELESAIKAN AKAD NIKAH
        // -------------------------------------------------------------
        $executionResponse = $this->actingAs($penghuluUser)->post(route('penghulu.schedules.execution', $assignment->id), [
            'execution_status' => 'completed',
            'field_notes' => 'Ijab qabul selesai dilaksanakan dengan sah disaksikan 2 orang saksi resmi.',
        ]);
        $executionResponse->assertRedirect();
        $executionResponse->assertSessionHas('success');

        $schedule->refresh();
        $application->refresh();
        $assignment->refresh();

        $this->assertEquals('completed', $schedule->status);
        $this->assertEquals('completed', $application->status);
        $this->assertEquals('completed', $assignment->status);

        // Notifikasi penyelesaian akad nikah ke Calon Pengantin
        $completionNotif = Notification::where('user_id', $groomUser->id)
            ->where('title', 'like', '%Akad Nikah Selesai%')
            ->latest()
            ->first();
        $this->assertNotNull($completionNotif, 'Calon Pengantin harus menerima notifikasi akad nikah selesai.');

        // Super Admin dashboard melihat status completed
        $superAdminFinal = $this->actingAs($superAdminUser)->get(route('superadmin.dashboard'));
        $superAdminFinal->assertOk();
        $superAdminFinal->assertSee('MN-202611-0001');
    }
}
