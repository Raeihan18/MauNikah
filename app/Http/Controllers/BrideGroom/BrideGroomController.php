<?php

namespace App\Http\Controllers\BrideGroom;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ApplicationDocument;
use App\Models\CoupleProfile;
use App\Models\InvitationAlbum;
use App\Models\InvitationPhoto;
use App\Models\MarriageApplication;
use App\Models\MarriageRequirement;
use App\Models\MassWeddingEvent;
use App\Models\MassWeddingRegistration;
use App\Models\Notification;
use App\Models\User;
use App\Models\WeddingInvitation;
use App\Models\WeddingTheme;
use App\Services\RequirementEngine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrideGroomController extends Controller
{
    protected RequirementEngine $requirementEngine;

    public function __construct(RequirementEngine $requirementEngine)
    {
        $this->requirementEngine = $requirementEngine;
    }

    protected function getOrCreateCoupleProfile($user): CoupleProfile
    {
        $profile = $user->coupleProfile;
        if (!$profile) {
            $initialGroomName = ($user->name && $user->name !== 'Calon Pengantin') ? $user->name : '';
            $profile = CoupleProfile::create([
                'user_id' => $user->id,
                'groom_nik' => '',
                'groom_name' => $initialGroomName,
                'groom_nickname' => '',
                'groom_birth_place' => '',
                'groom_birth_date' => now()->subYears(25)->toDateString(),
                'groom_gender' => 'Laki-laki',
                'groom_religion' => 'Islam',
                'groom_marital_status' => 'jejaka',
                'groom_job' => '',
                'groom_education' => '',
                'groom_citizenship' => 'WNI',
                'groom_phone' => $user->phone_number ?? '',
                'groom_email' => $user->email ?? '',
                'groom_address' => '',
                'groom_father_name' => '',
                'groom_mother_name' => '',
                'groom_child_order' => '',
                'bride_nik' => '',
                'bride_name' => '',
                'bride_nickname' => '',
                'bride_birth_place' => '',
                'bride_birth_date' => now()->subYears(23)->toDateString(),
                'bride_gender' => 'Perempuan',
                'bride_religion' => 'Islam',
                'bride_marital_status' => 'perawan',
                'bride_job' => '',
                'bride_education' => '',
                'bride_citizenship' => 'WNI',
                'bride_phone' => '',
                'bride_email' => '',
                'bride_address' => '',
                'bride_father_name' => '',
                'bride_mother_name' => '',
                'bride_child_order' => '',
                'guardian_type' => 'nasab',
                'guardian_relation' => '',
                'guardian_nik' => '',
                'guardian_name' => '',
                'guardian_birth_date' => null,
                'guardian_address' => '',
            ]);
        }
        return $profile;
    }

    public function dashboard()
    {
        $user = Auth::user();
        $profile = $this->getOrCreateCoupleProfile($user);

        $application = $profile->applications()->with(['schedule.assignment.officiant.user', 'documents'])->latest()->first();

        // Calculate progress steps
        $hasFilledProfile = !empty($profile->groom_name) && !empty($profile->bride_name) && !empty($profile->groom_nik) && !empty($profile->bride_nik);
        $hasApplication = $application !== null;
        $applicableRequirements = $this->requirementEngine->getApplicableRequirements($profile, $application);
        $totalRequirements = $applicableRequirements->count();

        $uploadedDocsCount = 0;
        $approvedDocsCount = 0;
        if ($application) {
            $uploadedDocsCount = $application->documents()->count();
            $approvedDocsCount = $application->documents()->where('status', 'approved')->count();
        }

        $isDocsComplete = $totalRequirements > 0 && $uploadedDocsCount >= $totalRequirements;
        $isVerified = $application && in_array($application->status, ['verified', 'scheduled', 'completed']);
        $hasSchedule = $application && $application->schedule !== null;

        // Progress percentage calculation
        $progress = 10;
        if ($hasFilledProfile)
            $progress += 20;
        if ($hasApplication)
            $progress += 15;
        if ($isDocsComplete)
            $progress += 25;
        if ($isVerified)
            $progress += 15;
        if ($hasSchedule)
            $progress = 100;

        // Ensure user has welcome notification if empty
        if ($user->notifications()->count() === 0) {
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Selamat datang di MauNikah!',
                'message' => 'Silakan lengkapi Data Kedua Mempelai pada menu sebelah kiri untuk memulai persiapan pernikahan Anda.',
                'type' => 'info',
                'is_read' => false,
                'created_at' => Carbon::now(),
            ]);
        }

        $notifications = $user->notifications()->latest()->take(5)->get();
        $unreadNotificationsCount = $user->notifications()->where('is_read', false)->count();
        $invitation = $profile->invitation;

        return view('pengantin.dashboard', compact(
            'profile',
            'application',
            'progress',
            'hasFilledProfile',
            'hasApplication',
            'isDocsComplete',
            'isVerified',
            'hasSchedule',
            'totalRequirements',
            'uploadedDocsCount',
            'approvedDocsCount',
            'notifications',
            'unreadNotificationsCount',
            'invitation'
        ));
    }

    public function showProfileForm()
    {
        $profile = $this->getOrCreateCoupleProfile(Auth::user());
        return view('pengantin.profile', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'groom_nik' => 'required|numeric|digits:16',
            'groom_name' => 'required|string|max:150',
            'groom_nickname' => 'nullable|string|max:50',
            'groom_birth_place' => 'required|string|max:100',
            'groom_birth_date' => 'required|date',
            'groom_gender' => 'nullable|string|max:20',
            'groom_religion' => 'nullable|string|max:50',
            'groom_marital_status' => 'required|in:jejaka,perjaka,duda_cerai,duda_mati',
            'groom_job' => 'required|string|max:100',
            'groom_education' => 'nullable|string|max:50',
            'groom_citizenship' => 'nullable|string|max:50',
            'groom_phone' => 'nullable|string|max:25',
            'groom_email' => 'nullable|email|max:150',
            'groom_address' => 'required|string',
            'groom_father_name' => 'nullable|string|max:150',
            'groom_mother_name' => 'nullable|string|max:150',
            'groom_child_order' => 'nullable|string|max:50',
            'bride_nik' => 'required|numeric|digits:16',
            'bride_name' => 'required|string|max:150',
            'bride_nickname' => 'nullable|string|max:50',
            'bride_birth_place' => 'required|string|max:100',
            'bride_birth_date' => 'required|date',
            'bride_gender' => 'nullable|string|max:20',
            'bride_religion' => 'nullable|string|max:50',
            'bride_marital_status' => 'required|in:perawan,janda_cerai,janda_mati',
            'bride_job' => 'required|string|max:100',
            'bride_education' => 'nullable|string|max:50',
            'bride_citizenship' => 'nullable|string|max:50',
            'bride_phone' => 'nullable|string|max:25',
            'bride_email' => 'nullable|email|max:150',
            'bride_address' => 'required|string',
            'bride_father_name' => 'nullable|string|max:150',
            'bride_mother_name' => 'nullable|string|max:150',
            'bride_child_order' => 'nullable|string|max:50',
            'guardian_type' => 'required|in:nasab,hakim',
            'guardian_name' => 'required|string|max:150',
            'guardian_relation' => 'nullable|string|max:50',
            'guardian_nik' => 'nullable|numeric|digits:16',
            'guardian_address' => 'nullable|string',
            'groom_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'bride_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $profile = $this->getOrCreateCoupleProfile(Auth::user());
        $data = $request->except(['groom_photo', 'bride_photo']);
        if (($data['groom_marital_status'] ?? '') === 'perjaka') {
            $data['groom_marital_status'] = 'jejaka';
        }
        $data['groom_gender'] = 'Laki-laki';
        $data['bride_gender'] = 'Perempuan';
        if (empty($data['groom_citizenship'])) {
            $data['groom_citizenship'] = 'WNI';
        }
        if (empty($data['bride_citizenship'])) {
            $data['bride_citizenship'] = 'WNI';
        }

        if ($request->hasFile('groom_photo')) {
            if ($profile->groom_photo) {
                $oldRel = str_replace('/storage/', '', parse_url($profile->groom_photo, PHP_URL_PATH));
                Storage::disk('public')->delete($oldRel);
                if (Storage::disk('local')->exists('public/' . $oldRel)) {
                    Storage::disk('local')->delete('public/' . $oldRel);
                }
            }
            $path = $request->file('groom_photo')->store('photos', 'public');
            $data['groom_photo'] = '/storage/' . $path;
        }

        if ($request->hasFile('bride_photo')) {
            if ($profile->bride_photo) {
                $oldRel = str_replace('/storage/', '', parse_url($profile->bride_photo, PHP_URL_PATH));
                Storage::disk('public')->delete($oldRel);
                if (Storage::disk('local')->exists('public/' . $oldRel)) {
                    Storage::disk('local')->delete('public/' . $oldRel);
                }
            }
            $path = $request->file('bride_photo')->store('photos', 'public');
            $data['bride_photo'] = '/storage/' . $path;
        }

        $profile->update($data);

        // Update User account display name dynamically to match newly filled bride & groom names
        $coupleName = trim($profile->groom_name . ($profile->bride_name ? ' & ' . $profile->bride_name : ''));
        if (!empty($coupleName)) {
            Auth::user()->update(['name' => $coupleName]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_COUPLE_PROFILE',
            'module' => 'PENGANTIN',
            'description' => 'Memperbarui data calon pengantin & wali (termasuk orang tua & nama panggilan).',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('pengantin.profile')->with('success', 'Data kedua mempelai, orang tua, dan wali berhasil disimpan! Seluruh data otomatis tersinkronisasi ke Undangan Digital.');
    }

    public function showApplicationForm()
    {
        $profile = Auth::user()->coupleProfile;
        $application = $profile->applications()->latest()->first();
        return view('pengantin.application', compact('profile', 'application'));
    }

    public function updateApplication(Request $request)
    {
        $request->validate([
            'dowry_description' => 'required|string|max:500',
            'dowry_nominal' => 'nullable|numeric',
            'contract_language' => 'required|string|max:50',
            'venue_type' => 'required|in:di_kua,luar_kua',
            'venue_address' => 'nullable|string',
            'proposed_date' => 'required|date|after_or_equal:today',
            'proposed_time' => 'required',
            'notes' => 'nullable|string',
        ]);

        $profile = Auth::user()->coupleProfile;
        $application = $profile->applications()->latest()->first();

        $data = $request->all();
        if (!$application) {
            $data['application_number'] = 'MN-' . date('Ym') . '-' . str_pad(MarriageApplication::count() + 1, 4, '0', STR_PAD_LEFT);
            $data['couple_profile_id'] = $profile->id;
            $data['status'] = 'draft';
            $application = MarriageApplication::create($data);
        } else {
            $application->update($data);
        }

        return redirect()->route('pengantin.documents')->with('success', 'Rincian rencana akad nikah berhasil disimpan. Jadwal ini otomatis tersinkron ke Undangan Digital.');
    }

    public function showDocuments()
    {
        $user = Auth::user();
        $profile = $this->getOrCreateCoupleProfile($user);

        $application = $profile->applications()->latest()->first();

        $applicableRequirements = $this->requirementEngine->getApplicableRequirements($profile, $application);
        $uploadedDocs = $application 
            ? $application->documents()->with('latestVerification')->get()->keyBy('requirement_id')
            : collect();

        $totalRequirementsCount = $applicableRequirements->count();
        $verifiedCount = $uploadedDocs->where('status', 'approved')->count();
        $pendingCount = $uploadedDocs->where('status', 'pending')->count();
        $revisionCount = $uploadedDocs->where('status', 'revision_needed')->count();
        $rejectedCount = $uploadedDocs->where('status', 'rejected')->count();
        $uploadedCount = $uploadedDocs->count();
        $unuploadedCount = max(0, $totalRequirementsCount - $uploadedCount);
        $progressPercent = $totalRequirementsCount > 0 ? round(($uploadedCount / $totalRequirementsCount) * 100) : 0;
        $isProfileComplete = !empty($profile->groom_name) && !empty($profile->groom_nik) && !empty($profile->bride_name) && !empty($profile->bride_nik);

        return view('pengantin.documents', compact(
            'profile', 'application', 'applicableRequirements', 'uploadedDocs',
            'totalRequirementsCount', 'verifiedCount', 'pendingCount', 'revisionCount', 'rejectedCount',
            'uploadedCount', 'unuploadedCount', 'progressPercent', 'isProfileComplete'
        ));
    }

    public function uploadDocument(Request $request)
    {
        $request->validate([
            'requirement_id' => 'required|exists:marriage_requirements,id',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'document_file.required' => 'Pilih file dokumen terlebih dahulu.',
            'document_file.mimes' => 'Format file harus berupa PDF, JPG, JPEG, atau PNG.',
            'document_file.max' => 'Ukuran file maksimal adalah 5MB.',
        ]);

        $user = Auth::user();
        $profile = $this->getOrCreateCoupleProfile($user);

        $application = $profile->applications()->latest()->first();
        if (!$application) {
            $application = MarriageApplication::create([
                'couple_profile_id' => $profile->id,
                'application_number' => 'MN-' . date('Ym') . '-' . str_pad(MarriageApplication::count() + 1, 4, '0', STR_PAD_LEFT),
                'application_type' => 'reguler',
                'dowry_description' => 'Sesuai kesepakatan keluarga',
                'contract_language' => 'Indonesia',
                'venue_type' => 'di_kua',
                'proposed_date' => now()->addDays(30)->toDateString(),
                'proposed_time' => '09:00:00',
                'status' => 'draft',
            ]);
        }

        $requirement = MarriageRequirement::findOrFail($request->requirement_id);

        $file = $request->file('document_file');
        $fileName = Str::slug($requirement->code) . '_' . time() . '.' . $file->getClientOriginalExtension();

        $filePath = $file->storeAs('private/documents/' . $application->id, $fileName);

        $doc = ApplicationDocument::updateOrCreate(
            [
                'marriage_application_id' => $application->id,
                'requirement_id' => $requirement->id,
            ],
            [
                'file_path' => $filePath,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'status' => 'pending',
            ]
        );

        $applicableReqCount = $this->requirementEngine->getApplicableRequirements($profile, $application)->count();
        $uploadedCount = $application->documents()->count();

        if ($uploadedCount >= $applicableReqCount && $application->status === 'draft') {
            $application->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            Notification::create([
                'user_id' => Auth::id(),
                'title' => 'Berkas Persyaratan Lengkap',
                'message' => 'Seluruh berkas persyaratan nikah Anda telah diajukan dan sedang menunggu pemeriksaan oleh Verifikator.',
                'type' => 'info',
                'action_url' => route('pengantin.documents'),
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPLOAD_DOCUMENT',
            'module' => 'PENGANTIN',
            'description' => 'Mengunggah berkas persyaratan: ' . $requirement->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Dokumen ' . $requirement->name . ' berhasil diunggah.');
    }

    public function downloadDocument($id)
    {
        $doc = ApplicationDocument::findOrFail($id);
        $user = Auth::user();

        $isOwner = $doc->application->coupleProfile->user_id === $user->id;
        $isStaff = $user->hasRole(['verifikator', 'penghulu', 'admin', 'super_admin']);

        if (!$isOwner && !$isStaff) {
            abort(403, 'Anda tidak berhak mengakses dokumen ini.');
        }

        if (!Storage::exists($doc->file_path)) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        return Storage::response($doc->file_path, $doc->original_name);
    }

    public function deleteDocument(Request $request, $id)
    {
        try {
            $doc = ApplicationDocument::with(['application.coupleProfile.user', 'requirement'])->findOrFail($id);
            $user = Auth::user();
            $coupleProfile = $doc->application?->coupleProfile;

            // 1. Memastikan dokumen benar-benar milik akun Calon Pengantin yang sedang login
            if (!$coupleProfile || $coupleProfile->user_id !== $user->id) {
                abort(403, 'Anda tidak berhak menghapus dokumen ini.');
            }

            $docName = $doc->requirement ? $doc->requirement->name : 'Dokumen Persyaratan';
            $originalName = $doc->original_name ?: basename($doc->file_path);
            $filePath = $doc->file_path;
            $prevStatus = $doc->status;
            $prevStatusLabel = match ($prevStatus) {
                'approved' => 'Terverifikasi (Disetujui)',
                'pending' => 'Menunggu Pemeriksaan',
                'revision_needed' => 'Perlu Perbaikan',
                'rejected' => 'Ditolak',
                default => ucfirst((string) $prevStatus),
            };

            $application = $doc->application;
            $groomName = $coupleProfile->groom_name ?: 'Calon Suami';
            $brideName = $coupleProfile->bride_name ?: '';
            $coupleDisplayName = trim($groomName . ($brideName ? ' & ' . $brideName : ''));

            // 2. Menghapus file fisik dari penyimpanan server / storage
            if ($filePath && Storage::exists($filePath)) {
                Storage::delete($filePath);
            }

            // 3. Menghapus referensi verifikasi dan file pada database
            $doc->verifications()->delete();
            $doc->delete();

            // 4. Update status pengajuan jika sebelumnya submitted/verified/in_review menjadi draft karena dokumen berkurang
            if ($application) {
                if (in_array($application->status, ['submitted', 'in_review', 'verified'])) {
                    $application->update([
                        'status' => 'draft',
                    ]);
                }
            }

            // 5. Notifikasi ke Verifikator dan Admin KUA jika dokumen yang dihapus sebelumnya Terverifikasi
            if ($prevStatus === 'approved') {
                $staffUsers = User::whereHas('roles', function ($q) {
                    $q->whereIn('name', ['verifikator', 'admin']);
                })->get();
                foreach ($staffUsers as $staff) {
                    Notification::create([
                        'user_id' => $staff->id,
                        'title' => 'Dokumen Terverifikasi Dihapus: ' . $docName,
                        'message' => "Calon pengantin {$coupleDisplayName} telah menghapus berkas {$docName} yang sebelumnya telah Terverifikasi. Status persyaratan dikembalikan menjadi Belum Diunggah.",
                        'type' => 'warning',
                        'action_url' => $application ? route('verifikator.applications.show', $application->id) : null,
                    ]);
                }
            }

            // 6. Pencatatan Riwayat Aktivitas Penghapusan (Activity Log)
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'DELETE_DOCUMENT',
                'module' => 'PENGANTIN',
                'description' => "Penghapusan berkas persyaratan: '{$docName}' (File sebelumnya: '{$originalName}'). Calon Pengantin: {$coupleDisplayName}. Pengguna: {$user->name}. Status sebelum dihapus: [{$prevStatusLabel}]. Status setelah dihapus: [Belum Diunggah]. Tanggal & waktu: " . now()->format('d/m/Y H:i:s'),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return back()->with('success', 'Dokumen Berhasil Dihapus! File dokumen telah dihapus dan status persyaratan diperbarui.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->with('error', 'Gagal Menghapus Dokumen! Dokumen tidak ditemukan atau sudah dihapus.');
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Menghapus Dokumen! Terjadi kesalahan saat memproses penghapusan.');
        }
    }

    public function printChecklist()
    {
        $profile = Auth::user()->coupleProfile;
        $application = $profile ? $profile->applications()->latest()->first() : null;

        $applicableRequirements = $profile ? $this->requirementEngine->getApplicableRequirements($profile, $application) : collect();
        $uploadedDocs = $application 
            ? $application->documents()->get()->keyBy('requirement_id')
            : collect();

        return view('pengantin.print_checklist', compact('profile', 'application', 'applicableRequirements', 'uploadedDocs'));
    }

    public function showInvitationBuilder()
    {
        $profile = Auth::user()->coupleProfile;
        $themes = WeddingTheme::where('is_active', true)->get();
        $invitation = $profile->invitation;
        $application = $profile->applications()->with('schedule')->latest()->first();

        // If invitation doesn't exist, bootstrap one linked with profile
        if (!$invitation) {
            $firstTheme = $themes->first();
            $slugCandidate = Str::slug(($profile->groom_name ?: $profile->groom_nickname) . '-' . ($profile->bride_name ?: $profile->bride_nickname));
            if (empty($slugCandidate) || $slugCandidate === '-') {
                $slugCandidate = 'pernikahan-' . $profile->id;
            }
            if (WeddingInvitation::where('slug', $slugCandidate)->exists()) {
                $slugCandidate .= '-' . rand(100, 999);
            }

            $invitation = WeddingInvitation::create([
                'couple_profile_id' => $profile->id,
                'wedding_theme_id' => $firstTheme ? $firstTheme->id : 1,
                'slug' => $slugCandidate,
                'subdomain' => $slugCandidate,
                'groom_nickname' => $profile->groom_nickname,
                'bride_nickname' => $profile->bride_nickname,
                'quote_title' => 'QS. Ar-Rum: 21',
                'quote_body' => 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.',
                'audio_background' => 'https://www.bensound.com/bensound-music/bensound-memories.mp3',
                'love_stories' => [
                    ['title' => 'Pertama Berjumpa', 'year' => '2023', 'story' => 'Pertemuan tak sengaja di sebuah seminar yang berujung pada percakapan hangat penuh makna.'],
                    ['title' => 'Momen Lamaran', 'year' => '2025', 'story' => 'Di hadapan kedua keluarga besar, niat tulus diikat dalam sebuah ikatan komitmen lamaran.'],
                    ['title' => 'Menuju Hari Bahagia', 'year' => '2026', 'story' => 'Memohon ridho Allah SWT dan doa restu untuk menyempurnakan separuh agama dalam ikatan suci pernikahan.'],
                ],
                'bank_accounts' => [
                    ['bank_name' => 'BCA', 'account_number' => '1234567890', 'account_holder' => $profile->groom_name ?: 'Calon Pengantin'],
                    ['bank_name' => 'Bank Syariah Indonesia (BSI)', 'account_number' => '7123456789', 'account_holder' => $profile->bride_name ?: 'Calon Pengantin'],
                ],
                'gift_address' => $profile->groom_address ?: 'Jl. Kemang Raya No. 10, Jakarta Selatan',
                'dress_code' => 'Bebas Rapi / Busana Muslim Pastel / Earth Tone',
                'enable_rsvp' => true,
                'is_published' => true,
            ]);
        }

        // Initialize default photo album if none exists
        if ($invitation->albums()->count() === 0) {
            InvitationAlbum::create([
                'wedding_invitation_id' => $invitation->id,
                'category' => 'prewedding',
                'title' => 'Prewedding Collection',
                'description' => 'Momen dokumentasi foto pranikah dan hari bahagia bernuansa elegan.',
                'order_index' => 1,
            ]);
        }

        $invitation->load(['albums.photos', 'wishes']);

        $pasFotoDoc = $application ? $application->documents()->whereHas('requirement', function($q) {
            $q->where('code', 'req-pas-foto');
        })->first() : null;

        return view('pengantin.invitation_builder', compact('profile', 'themes', 'invitation', 'application', 'pasFotoDoc'));
    }

    public function updateInvitation(Request $request)
    {
        $profile = Auth::user()->coupleProfile;
        $invitation = $profile->invitation;

        $rules = [
            'wedding_theme_id' => 'required|exists:wedding_themes,id',
            'slug' => 'required|alpha_dash|max:100|unique:wedding_invitations,slug,' . ($invitation ? $invitation->id : 'NULL'),
            'quote_title' => 'nullable|string|max:150',
            'quote_body' => 'nullable|string',
            'audio_background' => 'nullable|url',
            'streaming_link' => 'nullable|url',
            'gift_address' => 'nullable|string',
            'dress_code' => 'nullable|string|max:100',
            'enable_rsvp' => 'boolean',
            'is_published' => 'boolean',
        ];

        $request->validate($rules);

        $data = $request->only([
            'wedding_theme_id',
            'slug',
            'quote_title',
            'quote_body',
            'audio_background',
            'streaming_link',
            'gift_address',
            'dress_code',
            'enable_rsvp',
            'is_published'
        ]);

        $data['couple_profile_id'] = $profile->id;
        $data['subdomain'] = Str::slug($request->slug);

        // Reception details (Akad details are dynamically sourced from MarriageApplication)
        $currentDetails = $invitation?->event_details ?? [];
        $currentDetails['resepsi'] = [
            'date' => $request->resepsi_date,
            'time' => $request->resepsi_time,
            'location' => $request->resepsi_location,
            'address' => $request->resepsi_address,
            'map_url' => $request->resepsi_map_url,
        ];
        $data['event_details'] = $currentDetails;

        // Process Love Stories JSON
        if ($request->has('love_stories_title') && is_array($request->love_stories_title)) {
            $stories = [];
            foreach ($request->love_stories_title as $idx => $title) {
                if (!empty($title)) {
                    $stories[] = [
                        'title' => $title,
                        'year' => $request->love_stories_year[$idx] ?? '',
                        'story' => $request->love_stories_story[$idx] ?? '',
                    ];
                }
            }
            $data['love_stories'] = $stories;
        }

        // Process Bank Accounts JSON
        if ($request->has('bank_name') && is_array($request->bank_name)) {
            $banks = [];
            foreach ($request->bank_name as $idx => $bName) {
                if (!empty($bName) && !empty($request->account_number[$idx])) {
                    $banks[] = [
                        'bank_name' => $bName,
                        'account_number' => $request->account_number[$idx],
                        'account_holder' => $request->account_holder[$idx] ?? '',
                    ];
                }
            }
            $data['bank_accounts'] = $banks;
        }

        if ($invitation) {
            $invitation->update($data);
        } else {
            $invitation = WeddingInvitation::create($data);
        }

        return redirect()->route('pengantin.invitation')->with('success', 'Pengaturan undangan berhasil disimpan! Data nama mempelai, orang tua, dan jadwal akad otomatis tersinkron langsung dari biodata KUA.');
    }

    public function updatePhotos(Request $request)
    {
        $request->validate([
            'groom_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'bride_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'sync_from_kua_doc' => 'nullable|boolean',
        ], [
            'groom_photo.image' => 'File foto mempelai pria harus berupa gambar.',
            'groom_photo.mimes' => 'Format foto mempelai pria harus JPG, JPEG, PNG, atau WEBP.',
            'groom_photo.max' => 'Ukuran foto mempelai pria maksimal 3MB.',
            'bride_photo.image' => 'File foto mempelai wanita harus berupa gambar.',
            'bride_photo.mimes' => 'Format foto mempelai wanita harus JPG, JPEG, PNG, atau WEBP.',
            'bride_photo.max' => 'Ukuran foto mempelai wanita maksimal 3MB.',
        ]);

        $user = Auth::user();
        $profile = $this->getOrCreateCoupleProfile($user);

        $data = [];

        // Check if user requested syncing from KUA document (Pas Foto Gandeng)
        if ($request->boolean('sync_from_kua_doc')) {
            $application = $profile->applications()->latest()->first();
            $pasFotoDoc = $application ? $application->documents()->whereHas('requirement', function($q) {
                $q->whereIn('code', ['req-pas-foto', 'REQ_PAS_FOTO']);
            })->first() : null;

            if ($pasFotoDoc) {
                $content = null;
                if (Storage::disk('local')->exists($pasFotoDoc->file_path)) {
                    $content = Storage::disk('local')->get($pasFotoDoc->file_path);
                } elseif (Storage::exists($pasFotoDoc->file_path)) {
                    $content = Storage::get($pasFotoDoc->file_path);
                }

                if ($content !== null) {
                    $ext = pathinfo($pasFotoDoc->original_name ?: $pasFotoDoc->file_path, PATHINFO_EXTENSION) ?: 'png';
                    $newFileName = 'photos/kua_pas_foto_' . $profile->id . '_' . time() . '.' . $ext;
                    Storage::disk('public')->put($newFileName, $content);
                    $syncedUrl = '/storage/' . $newFileName;
                    $data['groom_photo'] = $syncedUrl;
                    $data['bride_photo'] = $syncedUrl;
                }
            }
        }

        if ($request->hasFile('groom_photo')) {
            if ($profile->groom_photo) {
                $oldRel = str_replace('/storage/', '', parse_url($profile->groom_photo, PHP_URL_PATH));
                Storage::disk('public')->delete($oldRel);
                if (Storage::disk('local')->exists('public/' . $oldRel)) {
                    Storage::disk('local')->delete('public/' . $oldRel);
                }
            }
            $path = $request->file('groom_photo')->store('photos', 'public');
            $data['groom_photo'] = '/storage/' . $path;
        } elseif ($request->boolean('remove_groom_photo')) {
            if ($profile->groom_photo) {
                $oldRel = str_replace('/storage/', '', parse_url($profile->groom_photo, PHP_URL_PATH));
                Storage::disk('public')->delete($oldRel);
                if (Storage::disk('local')->exists('public/' . $oldRel)) {
                    Storage::disk('local')->delete('public/' . $oldRel);
                }
            }
            $data['groom_photo'] = null;
        }

        if ($request->hasFile('bride_photo')) {
            if ($profile->bride_photo) {
                $oldRel = str_replace('/storage/', '', parse_url($profile->bride_photo, PHP_URL_PATH));
                Storage::disk('public')->delete($oldRel);
                if (Storage::disk('local')->exists('public/' . $oldRel)) {
                    Storage::disk('local')->delete('public/' . $oldRel);
                }
            }
            $path = $request->file('bride_photo')->store('photos', 'public');
            $data['bride_photo'] = '/storage/' . $path;
        } elseif ($request->boolean('remove_bride_photo')) {
            if ($profile->bride_photo) {
                $oldRel = str_replace('/storage/', '', parse_url($profile->bride_photo, PHP_URL_PATH));
                Storage::disk('public')->delete($oldRel);
                if (Storage::disk('local')->exists('public/' . $oldRel)) {
                    Storage::disk('local')->delete('public/' . $oldRel);
                }
            }
            $data['bride_photo'] = null;
        }

        if (!empty($data)) {
            $profile->update($data);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_COUPLE_PHOTOS',
            'module' => 'PENGANTIN',
            'description' => 'Memperbarui foto profil kedua mempelai.',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Foto profil mempelai berhasil diperbarui dan tersinkron ke Undangan Digital!');
    }

    public function storeAlbum(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'category' => 'required|string|in:prewedding,groom,bride,lamaran,together,memories',
            'description' => 'nullable|string',
        ]);

        $profile = Auth::user()->coupleProfile;
        $invitation = $profile->invitation;

        if (!$invitation) {
            return back()->with('error', 'Silakan simpan pengaturan undangan terlebih dahulu.');
        }

        InvitationAlbum::create([
            'wedding_invitation_id' => $invitation->id,
            'category' => $request->category,
            'title' => $request->title,
            'description' => $request->description,
            'order_index' => $invitation->albums()->count() + 1,
        ]);

        return back()->with('success', 'Album foto baru "' . $request->title . '" berhasil dibuat!');
    }

    public function uploadAlbumPhotos(Request $request)
    {
        $request->validate([
            'album_id' => 'required|exists:invitation_albums,id',
            'photos' => 'required|array|min:1',
            'photos.*' => 'image|mimes:jpeg,jpg,png,webp|max:5120',
            'caption' => 'nullable|string|max:255',
        ]);

        $profile = Auth::user()->coupleProfile;
        $invitation = $profile->invitation;
        $album = $invitation->albums()->findOrFail($request->album_id);

        $uploadedCount = 0;
        foreach ($request->file('photos') as $idx => $photoFile) {
            $path = $photoFile->store('invitation_gallery/' . $invitation->id, 'public');
            $webPath = '/storage/' . $path;

            $photo = InvitationPhoto::create([
                'invitation_album_id' => $album->id,
                'file_path' => $webPath,
                'caption' => $request->caption,
                'order_index' => $album->photos()->count() + 1,
            ]);

            // Set as cover if album has none
            if (!$album->cover_photo_id) {
                $album->update(['cover_photo_id' => $photo->id]);
            }

            $uploadedCount++;
        }

        return back()->with('success', "Berhasil mengunggah {$uploadedCount} foto ke album {$album->title}!");
    }

    public function deletePhoto($id)
    {
        $profile = Auth::user()->coupleProfile;
        $invitation = $profile->invitation;
        
        $photo = InvitationPhoto::whereHas('album', function ($q) use ($invitation) {
            $q->where('wedding_invitation_id', $invitation->id);
        })->findOrFail($id);

        $album = $photo->album;
        if ($album->cover_photo_id === $photo->id) {
            $album->update(['cover_photo_id' => null]);
        }

        if ($photo->file_path) {
            $relPath = str_replace('/storage/', '', parse_url($photo->file_path, PHP_URL_PATH));
            if (Storage::disk('public')->exists($relPath)) {
                Storage::disk('public')->delete($relPath);
            }
        }

        $photo->delete();

        return back()->with('success', 'Foto berhasil dihapus dari album.');
    }

    public function setPhotoCover($id)
    {
        $profile = Auth::user()->coupleProfile;
        $invitation = $profile->invitation;
        
        $photo = InvitationPhoto::whereHas('album', function ($q) use ($invitation) {
            $q->where('wedding_invitation_id', $invitation->id);
        })->findOrFail($id);

        $photo->album->update(['cover_photo_id' => $photo->id]);

        return back()->with('success', 'Foto berhasil dijadikan sampul album!');
    }

    public function deleteAlbum($id)
    {
        $profile = Auth::user()->coupleProfile;
        $invitation = $profile->invitation;
        
        $album = $invitation->albums()->findOrFail($id);
        $album->photos()->delete();
        $album->delete();

        return back()->with('success', 'Album dan seluruh foto di dalamnya berhasil dihapus.');
    }

    public function submitMassWedding(Request $request)
    {
        $request->validate([
            'mass_wedding_event_id' => 'required|exists:mass_wedding_events,id',
        ]);

        $profile = Auth::user()->coupleProfile;
        $event = MassWeddingEvent::findOrFail($request->mass_wedding_event_id);

        $existing = MassWeddingRegistration::where('mass_wedding_event_id', $event->id)
            ->where('couple_profile_id', $profile->id)
            ->first();

        if ($existing) {
            return back()->with('info', 'Anda sudah terdaftar pada kegiatan nikah massal ini.');
        }

        $regNumber = 'MW-' . date('Ymd') . '-' . str_pad(MassWeddingRegistration::count() + 1, 3, '0', STR_PAD_LEFT);

        MassWeddingRegistration::create([
            'registration_number' => $regNumber,
            'mass_wedding_event_id' => $event->id,
            'couple_profile_id' => $profile->id,
            'status' => 'submitted',
        ]);

        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'Pendaftaran Nikah Massal Berhasil',
            'message' => 'Pendaftaran kegiatan ' . $event->title . ' berhasil dikirim dengan Nomor Registrasi: ' . $regNumber,
            'type' => 'success',
            'action_url' => route('pengantin.dashboard'),
        ]);

        return back()->with('success', 'Pendaftaran nikah massal berhasil dikirim! Silakan tunggu konfirmasi seleksi admin.');
    }

    public function notifications()
    {
        $notifications = Auth::user()->notifications()->paginate(15);
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);

        return view('pengantin.notifications', compact('notifications'));
    }
}
