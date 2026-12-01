<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WeddingInvitation;
use Tests\TestCase;

class MauNikahRolesTest extends TestCase
{
    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/panduan')->assertStatus(200);
        $this->get('/nikah-massal')->assertStatus(200);
        $this->get('/tema-undangan')->assertStatus(200);
        
        $invitation = WeddingInvitation::first();
        if ($invitation) {
            $this->get('/undangan/' . $invitation->slug)->assertStatus(200);
        }
    }

    public function test_calon_pengantin_dashboard_accessible(): void
    {
        $user = User::where('email', 'pengantin@maunikah.test')->first();
        $response = $this->actingAs($user)->get('/pengantin/dashboard');
        $response->assertStatus(200)
                 ->assertSee('Langkah awal menuju')
                 ->assertSee('Tahapan Persiapan Pernikahan')
                 ->assertSee('Dokumen Persyaratan')
                 ->assertSee('Status Pengajuan Nikah')
                 ->assertSee('Undangan Digital Saya')
                 ->assertSee('Notifikasi Terbaru');

        $this->actingAs($user)->get('/pengantin/profile')->assertStatus(200);
        $this->actingAs($user)->get('/pengantin/application')->assertStatus(200);
        $this->actingAs($user)->get('/pengantin/dokumen')->assertStatus(200);
        $this->actingAs($user)->get('/pengantin/undangan')->assertStatus(200);
    }

    public function test_verifikator_dashboard_accessible(): void
    {
        $user = User::where('email', 'verifikator@maunikah.test')->first();
        $this->actingAs($user)->get('/verifikator/dashboard')->assertStatus(200);
        $pengajuanResponse = $this->actingAs($user)->get('/verifikator/pengajuan');
        $pengajuanResponse->assertStatus(200)
            ->assertSee('Calon Suami')
            ->assertSee('Calon Istri')
            ->assertSee('NIK:')
            ->assertSee('TTL:')
            ->assertSee('Status:')
            ->assertSee('Alamat:');
        $this->actingAs($user)->get('/verifikator/riwayat')->assertStatus(200);
    }

    public function test_penghulu_dashboard_accessible(): void
    {
        $user = User::where('email', 'penghulu@maunikah.test')->first();
        $this->actingAs($user)->get('/penghulu/dashboard')->assertStatus(200);
        $this->actingAs($user)->get('/penghulu/jadwal')->assertStatus(200);
    }

    public function test_admin_dashboard_accessible(): void
    {
        $user = User::where('email', 'admin@maunikah.test')->first();
        $this->actingAs($user)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($user)->get('/admin/pengantin')->assertStatus(200);
        $this->actingAs($user)->get('/admin/jadwal')->assertStatus(200);
        $this->actingAs($user)->get('/admin/petugas')->assertStatus(200);
        $this->actingAs($user)->get('/admin/nikah-massal')->assertStatus(200);
        $this->actingAs($user)->get('/admin/banners')->assertStatus(200);
        $this->actingAs($user)->get('/admin/panduan')->assertStatus(200);
        $this->actingAs($user)->get('/admin/laporan')->assertStatus(200);
    }

    public function test_superadmin_dashboard_accessible(): void
    {
        $user = User::where('email', 'superadmin@maunikah.test')->first();
        $this->actingAs($user)->get('/superadmin/dashboard')->assertStatus(200);
        $this->actingAs($user)->get('/superadmin/pengguna')->assertStatus(200);
        $this->actingAs($user)->get('/superadmin/roles')->assertStatus(200);
        $this->actingAs($user)->get('/superadmin/tema-undangan')->assertStatus(200);
        $this->actingAs($user)->get('/superadmin/pengaturan')->assertStatus(200);
        $this->actingAs($user)->get('/superadmin/log-aktivitas')->assertStatus(200);
    }

    public function test_unauthorized_access_is_blocked(): void
    {
        $pengantin = User::where('email', 'pengantin@maunikah.test')->first();
        // Calon pengantin cannot access verifikator, penghulu, admin, or superadmin portals
        $this->actingAs($pengantin)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($pengantin)->get('/verifikator/dashboard')->assertStatus(403);
        $this->actingAs($pengantin)->get('/penghulu/dashboard')->assertStatus(403);
        $this->actingAs($pengantin)->get('/superadmin/dashboard')->assertStatus(403);
    }
}
