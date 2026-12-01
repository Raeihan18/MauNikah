<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\CoupleProfile;
use App\Models\Guide;
use App\Models\InvitationAlbum;
use App\Models\InvitationPhoto;
use App\Models\MarriageApplication;
use App\Models\MarriageRequirement;
use App\Models\MassWeddingEvent;
use App\Models\Officiant;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingInvitation;
use App\Models\WeddingTheme;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $roles = [
            ['name' => 'super_admin', 'display_name' => 'Super Admin', 'description' => 'Administrator tertinggi sistem dan konfigurasi global'],
            ['name' => 'admin', 'display_name' => 'Administrator KUA', 'description' => 'Pengelola operasional pendaftaran, jadwal, nikah massal dan petugas'],
            ['name' => 'verifikator', 'display_name' => 'Petugas Verifikator', 'description' => 'Petugas pemeriksa kelengkapan dan keabsahan berkas'],
            ['name' => 'penghulu', 'display_name' => 'Penghulu / Petugas Akad', 'description' => 'Petugas pencatat nikah pelaksana akad di lapangan'],
            ['name' => 'calon_pengantin', 'display_name' => 'Calon Pengantin', 'description' => 'Pengguna umum pemohon persiapan administrasi pernikahan'],
        ];

        foreach ($roles as $r) {
            Role::firstOrCreate(['name' => $r['name']], $r);
        }

        // 2. Default Users
        $defaultPassword = Hash::make('password123');

        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@maunikah.test'],
            [
                'name' => 'Super Administrator',
                'phone_number' => '081234567890',
                'password' => $defaultPassword,
                'is_active' => true,
            ]
        );
        $superAdmin->assignRole('super_admin');

        $admin = User::firstOrCreate(
            ['email' => 'admin@maunikah.test'],
            [
                'name' => 'Ahmad Fauzi, S.Ag (Admin KUA)',
                'phone_number' => '081234567891',
                'password' => $defaultPassword,
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        $verifikator = User::firstOrCreate(
            ['email' => 'verifikator@maunikah.test'],
            [
                'name' => 'Siti Nurhaliza, S.H (Verifikator)',
                'phone_number' => '081234567892',
                'password' => $defaultPassword,
                'is_active' => true,
            ]
        );
        $verifikator->assignRole('verifikator');

        $penghulu = User::firstOrCreate(
            ['email' => 'penghulu@maunikah.test'],
            [
                'name' => 'Drs. H. M. Syarifuddin, M.H (Penghulu)',
                'phone_number' => '081234567893',
                'password' => $defaultPassword,
                'is_active' => true,
            ]
        );
        $penghulu->assignRole('penghulu');

        Officiant::firstOrCreate(
            ['user_id' => $penghulu->id],
            [
                'nip' => '197508122002121003',
                'specialization' => 'Bahasa Arab & Indonesia',
                'assigned_kua' => 'KUA Kecamatan Menteng',
                'is_available' => true,
            ]
        );

        $pengantin = User::firstOrCreate(
            ['email' => 'pengantin@maunikah.test'],
            [
                'name' => 'Muhammad Raeihan Nur & Siti Anisa Rahmawati',
                'phone_number' => '081234567894',
                'password' => $defaultPassword,
                'is_active' => true,
            ]
        );
        $pengantin->update(['name' => 'Muhammad Raeihan Nur & Siti Anisa Rahmawati']);
        $pengantin->assignRole('calon_pengantin');

        // 3. Marriage Requirements Master
        $requirements = [
            [
                'code' => 'REQ_N1',
                'name' => 'Surat Pengantar Kelurahan (Model N1)',
                'description' => 'Surat pengantar nikah dari kantor desa/kelurahan setempat.',
                'target_party' => 'both',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'REQ_N2',
                'name' => 'Surat Permohonan Kehendak Nikah (Model N2)',
                'description' => 'Surat permohonan kehendak nikah dari calon pengantin.',
                'target_party' => 'both',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'REQ_N4',
                'name' => 'Surat Persetujuan Mempelai (Model N4)',
                'description' => 'Surat persetujuan kedua calon mempelai yang ditandatangani bersama.',
                'target_party' => 'both',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'REQ_KTP_PRIA',
                'name' => 'KTP Calon Suami',
                'description' => 'Scan/foto e-KTP calon mempelai pria.',
                'target_party' => 'groom',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'REQ_KTP_WANITA',
                'name' => 'KTP Calon Istri',
                'description' => 'Scan/foto e-KTP calon mempelai wanita.',
                'target_party' => 'bride',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 5,
            ],
            [
                'code' => 'REQ_KK_PRIA',
                'name' => 'Kartu Keluarga (KK) Calon Suami',
                'description' => 'Scan Kartu Keluarga calon mempelai pria.',
                'target_party' => 'groom',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 6,
            ],
            [
                'code' => 'REQ_KK_WANITA',
                'name' => 'Kartu Keluarga (KK) Calon Istri',
                'description' => 'Scan Kartu Keluarga calon mempelai wanita.',
                'target_party' => 'bride',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 7,
            ],
            [
                'code' => 'REQ_AKTA_LAHIR',
                'name' => 'Akta Kelahiran Kedua Mempelai',
                'description' => 'Scan Akta Kelahiran atau Surat Keterangan Lahir.',
                'target_party' => 'both',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 8,
            ],
            [
                'code' => 'REQ_PAS_FOTO',
                'name' => 'Pas Foto Gandeng (Latar Biru)',
                'description' => 'Pas foto berdampingan ukuran 2x3 (4 lembar) dan 4x6 (2 lembar) latar belakang biru.',
                'target_party' => 'both',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 9,
            ],
            [
                'code' => 'REQ_IMUNISASI',
                'name' => 'Surat Keterangan Kesehatan / Imunisasi TT',
                'description' => 'Surat keterangan bebas Tetanus Toksoid dan cek kesehatan pranikah dari Puskesmas.',
                'target_party' => 'bride',
                'condition_key' => 'always',
                'is_mandatory' => true,
                'sort_order' => 10,
            ],
            // Kondisional Acara (Luar KUA)
            [
                'code' => 'REQ_PNBP_LUAR_KUA',
                'name' => 'Bukti Setor PNBP Nikah Luar KUA',
                'description' => 'Bukti pembayaran biaya nikah di luar jam kantor/luar KUA sebesar Rp600.000 via Bank Persepsi.',
                'target_party' => 'both',
                'condition_key' => 'non_kua',
                'is_mandatory' => true,
                'sort_order' => 11,
            ],
            // Kondisional Status & Khusus
            [
                'code' => 'REQ_AKTA_CERAI_PRIA',
                'name' => 'Akta Cerai Calon Suami',
                'description' => 'Wajib bagi calon suami yang berstatus Duda Cerai Hidup.',
                'target_party' => 'groom',
                'condition_key' => 'groom_divorced',
                'is_mandatory' => true,
                'sort_order' => 12,
            ],
            [
                'code' => 'REQ_SURAT_KEMATIAN_PRIA',
                'name' => 'Surat Kematian Istri (Model N6)',
                'description' => 'Wajib bagi calon suami yang berstatus Duda Cerai Mati.',
                'target_party' => 'groom',
                'condition_key' => 'groom_widowed',
                'is_mandatory' => true,
                'sort_order' => 13,
            ],
            [
                'code' => 'REQ_AKTA_CERAI_WANITA',
                'name' => 'Akta Cerai Calon Istri',
                'description' => 'Wajib bagi calon istri yang berstatus Janda Cerai Hidup.',
                'target_party' => 'bride',
                'condition_key' => 'bride_divorced',
                'is_mandatory' => true,
                'sort_order' => 14,
            ],
            [
                'code' => 'REQ_SURAT_KEMATIAN_WANITA',
                'name' => 'Surat Kematian Suami (Model N6)',
                'description' => 'Wajib bagi calon istri yang berstatus Janda Cerai Mati.',
                'target_party' => 'bride',
                'condition_key' => 'bride_widowed',
                'is_mandatory' => true,
                'sort_order' => 15,
            ],
            [
                'code' => 'REQ_DISPENSASI',
                'name' => 'Surat Dispensasi Pengadilan Agama',
                'description' => 'Wajib jika salah satu calon pengantin berusia di bawah 19 tahun.',
                'target_party' => 'both',
                'condition_key' => 'under_19',
                'is_mandatory' => true,
                'sort_order' => 16,
            ],
            [
                'code' => 'REQ_WALI_HAKIM',
                'name' => 'Surat Penetapan Wali Hakim',
                'description' => 'Penetapan dari Pengadilan Agama bila tidak ada wali nasab / wali enggan.',
                'target_party' => 'bride',
                'condition_key' => 'wali_hakim',
                'is_mandatory' => true,
                'sort_order' => 17,
            ],
        ];

        foreach ($requirements as $req) {
            MarriageRequirement::firstOrCreate(['code' => $req['code']], $req);
        }

        // 4. Wedding Themes Master
        $themes = [
            [
                'name' => 'Royal Champagne Gold',
                'slug' => 'royal-gold',
                'blade_view' => 'invitations.themes.royal_gold',
                'thumbnail' => '/images/theme-royal-gold.jpg',
                'color_palette' => ['primary' => '#5C4033', 'accent' => '#C5A059', 'bg' => '#FAF6F0'],
                'is_active' => true,
            ],
            [
                'name' => 'Modern Warm Walnut',
                'slug' => 'warm-walnut',
                'blade_view' => 'invitations.themes.warm_walnut',
                'thumbnail' => '/images/theme-warm-walnut.jpg',
                'color_palette' => ['primary' => '#3E2723', 'accent' => '#D7CCC8', 'bg' => '#F5F5F0'],
                'is_active' => true,
            ],
            [
                'name' => 'Romantic Botanical Floral',
                'slug' => 'romantic-floral',
                'blade_view' => 'invitations.themes.romantic_floral',
                'thumbnail' => '/images/theme-romantic-floral.jpg',
                'color_palette' => ['primary' => '#2D6A4F', 'accent' => '#B7E4C7', 'bg' => '#F8FAF8'],
                'is_active' => true,
            ],
            [
                'name' => 'Classic Minimalist Ivory',
                'slug' => 'classic-ivory',
                'blade_view' => 'invitations.themes.classic_ivory',
                'thumbnail' => '/images/theme-classic-ivory.jpg',
                'color_palette' => ['primary' => '#1F2937', 'accent' => '#9CA3AF', 'bg' => '#FFFFFF'],
                'is_active' => true,
            ],
        ];

        foreach ($themes as $t) {
            WeddingTheme::firstOrCreate(['slug' => $t['slug']], $t);
        }

        // 5. Couple Profile with comprehensive applicant biodata
        $sampleProfile = CoupleProfile::firstOrCreate(
            ['user_id' => $pengantin->id],
            [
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
                'groom_photo' => '/storage/photos/5i4ERXYitPCguEmTnHNBl57tgU8VtOL8zbXRHirS.jpg',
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
                'bride_photo' => '/storage/photos/r90e4sN3a7yP5qElPUJXVgSYpPIKB1NrUGRI83yW.jpg',
                'guardian_type' => 'nasab',
                'guardian_name' => 'H. Bambang Sulistyo',
                'guardian_relation' => 'Ayah Kandung',
                'guardian_nik' => '3273021005700001',
                'guardian_birth_date' => '1970-05-10',
                'guardian_address' => 'Jl. Dr. Setiabudi No. 45, Kota Bandung',
            ]
        );
        $sampleProfile->update([
            'groom_name' => 'Muhammad Raeihan Nur',
            'groom_nik' => '3273012511010001',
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
            'groom_photo' => '/storage/photos/5i4ERXYitPCguEmTnHNBl57tgU8VtOL8zbXRHirS.jpg',
            'bride_name' => 'Siti Anisa Rahmawati',
            'bride_nik' => '3273022511030002',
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
            'bride_photo' => '/storage/photos/r90e4sN3a7yP5qElPUJXVgSYpPIKB1NrUGRI83yW.jpg',
            'guardian_type' => 'nasab',
            'guardian_name' => 'H. Bambang Sulistyo',
            'guardian_relation' => 'Ayah Kandung',
            'guardian_nik' => '3273021005700001',
            'guardian_birth_date' => '1970-05-10',
            'guardian_address' => 'Jl. Dr. Setiabudi No. 45, Kota Bandung',
        ]);

        // 5b. Default Marriage Application (MN-202611-0001)
        $sampleApp = MarriageApplication::firstOrCreate(
            ['application_number' => 'MN-202611-0001'],
            [
                'couple_profile_id' => $sampleProfile->id,
                'application_type' => 'reguler',
                'dowry_description' => 'Seperangkat alat sholat dan logam mulia 10 gram',
                'dowry_nominal' => 12500000,
                'contract_language' => 'Indonesia',
                'venue_type' => 'di_kua',
                'venue_address' => 'Balai Nikah Kantor Urusan Agama (KUA)',
                'proposed_date' => '2027-01-07',
                'proposed_time' => '09:00:00',
                'status' => 'submitted',
                'notes' => 'Permohonan pendaftaran pernikahan reguler.',
                'submitted_at' => now(),
            ]
        );

        // Upload sample application documents so Verifikator has real docs to review
        $reqs = MarriageRequirement::take(10)->get();
        foreach ($reqs as $rq) {
            \App\Models\ApplicationDocument::firstOrCreate(
                [
                    'marriage_application_id' => $sampleApp->id,
                    'requirement_id' => $rq->id,
                ],
                [
                    'file_path' => 'documents/' . $sampleApp->id . '/' . strtolower(str_replace(' ', '_', $rq->name)) . '.pdf',
                    'original_name' => $rq->name . '.pdf',
                    'file_size' => 1024 * 850,
                    'mime_type' => 'application/pdf',
                    'status' => 'pending',
                ]
            );
        }

        // 6. Digital Invitation linked with profile
        $themeGold = WeddingTheme::where('slug', 'royal-gold')->first();
        $sampleInvitation = WeddingInvitation::firstOrCreate(
            ['couple_profile_id' => $sampleProfile->id],
            [
                'wedding_theme_id' => $themeGold ? $themeGold->id : 1,
                'slug' => 'undangan-' . $sampleProfile->id,
                'subdomain' => 'undangan-' . $sampleProfile->id,
                'groom_nickname' => '',
                'bride_nickname' => '',
                'groom_parents' => null,
                'bride_parents' => null,
                'quote_title' => 'QS. Ar-Rum: 21',
                'quote_body' => 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.',
                'audio_background' => 'https://www.bensound.com/bensound-music/bensound-memories.mp3',
                'love_stories' => [
                    ['title' => 'Pertama Berjumpa', 'year' => '', 'story' => 'Pertemuan berharga yang berujung pada percakapan hangat penuh makna.'],
                    ['title' => 'Momen Lamaran', 'year' => '', 'story' => 'Di hadapan kedua keluarga besar, niat tulus diikat dalam sebuah ikatan komitmen pertunangan suci.'],
                    ['title' => 'Menuju Hari Bahagia', 'year' => '', 'story' => 'Memohon ridho Allah SWT dan doa restu untuk menyempurnakan separuh agama dalam ikatan suci pernikahan.'],
                ],
                'bank_accounts' => [
                    ['bank_name' => 'BCA', 'account_number' => '1234567890', 'account_holder' => 'Calon Pengantin'],
                    ['bank_name' => 'Bank Syariah Indonesia (BSI)', 'account_number' => '7123456789', 'account_holder' => 'Calon Pengantin'],
                ],
                'gift_address' => '',
                'dress_code' => 'Busana Muslim Elegan / Pastel / Earth Tone',
                'event_details' => [
                    'akad' => [
                        'date' => Carbon::now()->addDays(20)->format('d F Y'),
                        'time' => '09:00 - 11:00 WIB',
                        'location' => 'Balai Nikah Kantor Urusan Agama (KUA)',
                        'address' => 'Kantor Urusan Agama (KUA)',
                    ],
                ],
                'enable_rsvp' => true,
                'is_published' => true,
            ]
        );

        // Sample Photo Albums
        if ($sampleInvitation->albums()->count() === 0) {
            $albPrewedding = InvitationAlbum::create([
                'wedding_invitation_id' => $sampleInvitation->id,
                'category' => 'prewedding',
                'title' => 'Prewedding Collection',
                'description' => 'Dokumentasi foto pranikah di alam terbuka dengan busana tradisional modern.',
                'order_index' => 1,
            ]);

            InvitationPhoto::create([
                'invitation_album_id' => $albPrewedding->id,
                'file_path' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Kisah Kasih di Bawah Senja',
                'order_index' => 1,
            ]);
            InvitationPhoto::create([
                'invitation_album_id' => $albPrewedding->id,
                'file_path' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Langkah Menuju Hari Bahagia',
                'order_index' => 2,
            ]);
            InvitationPhoto::create([
                'invitation_album_id' => $albPrewedding->id,
                'file_path' => 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Penyematan Cincin Pertunangan',
                'order_index' => 3,
            ]);
            InvitationPhoto::create([
                'invitation_album_id' => $albPrewedding->id,
                'file_path' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Doa Restu Orang Tua',
                'order_index' => 4,
            ]);
        }

        // 7. Mass Wedding Event
        MassWeddingEvent::firstOrCreate(
            ['slug' => 'nikah-massal-berkah-nusantara-2026'],
            [
                'title' => 'Nikah Massal Berkah Nusantara 2026',
                'banner_image' => '/images/mass-wedding-banner.jpg',
                'event_date' => Carbon::now()->addDays(45)->toDateString(),
                'event_time' => '08:00:00',
                'location_name' => 'Auditorium Utama Balai Kota',
                'location_address' => 'Jl. Medan Merdeka Selatan No. 8-9, Jakarta Pusat',
                'quota' => 50,
                'registration_start' => Carbon::now()->subDays(5)->toDateString(),
                'registration_end' => Carbon::now()->addDays(25)->toDateString(),
                'description' => 'Program Nikah Massal Gratis terpadu diperuntukkan bagi pasangan yang ingin melangsungkan pernikahan resmi secara syar\'i dan hukum negara. Dilengkapi fasilitas rias pengantin, cinderamata mahar, buku nikah resmi, dan resepsi sederhana gratis.',
                'special_conditions' => 'KTP domisili DKI Jakarta/Jawa Barat, Surat Keterangan Tidak Mampu (SKTM) dari Kelurahan, dan berkas N1-N4 lengkap.',
                'status' => 'open',
                'created_by' => $admin->id,
            ]
        );

        // 8. Banners
        Banner::firstOrCreate(
            ['title' => 'Pendaftaran Nikah Massal Berkah Nusantara 2026 Dibuka!'],
            [
                'image_url' => '/images/banners/banner-nikah-massal.jpg',
                'link_url' => '/nikah-massal/nikah-massal-berkah-nusantara-2026',
                'position' => 'home_hero',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        Banner::firstOrCreate(
            ['title' => 'Layanan Pembuatan Undangan Online Gratis di MauNikah'],
            [
                'image_url' => '/images/banners/banner-undangan.jpg',
                'link_url' => '/tema-undangan',
                'position' => 'home_hero',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        // 9. Guides
        Guide::firstOrCreate(
            ['slug' => 'prosedur-lengkap-administrasi-pernikahan'],
            [
                'title' => 'Prosedur & Tahapan Pengurusan Administrasi Nikah di KUA',
                'category' => 'Alur Nikah',
                'content' => 'Langkah pengurusan administrasi pernikahan dimulai dari tingkat Kelurahan untuk mendapatkan formulir N1 s.d N4, dilanjutkan dengan pemeriksaan kesehatan di Puskesmas, hingga pendaftaran online di platform MauNikah minimal 10 hari kerja sebelum akad nikah.',
                'order_index' => 1,
                'is_published' => true,
                'author_id' => $admin->id,
            ]
        );

        Guide::firstOrCreate(
            ['slug' => 'ketentuan-biaya-dan-tempat-akad'],
            [
                'title' => 'Ketentuan Biaya & Pilihan Lokasi Akad Nikah',
                'category' => 'Biaya & Regulasi',
                'content' => 'Berdasarkan Peraturan Pemerintah (PP) No. 59 Tahun 2018, pelaksanaan akad nikah di Kantor KUA pada hari dan jam kerja adalah GRATIS (Rp 0). Apabila akad dilaksanakan di luar Kantor KUA atau di luar hari kerja, dikenakan tarif PNBP sebesar Rp 600.000 yang disetorkan langsung ke Kas Negara.',
                'order_index' => 2,
                'is_published' => true,
                'author_id' => $admin->id,
            ]
        );
    }
}
