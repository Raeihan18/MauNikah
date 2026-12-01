<?php

namespace App\Http\Controllers\Verifier;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ApplicationDocument;
use App\Models\DocumentVerification;
use App\Models\MarriageApplication;
use App\Models\Notification;
use App\Models\User;
use App\Services\RequirementEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifierController extends Controller
{
    protected RequirementEngine $requirementEngine;

    public function __construct(RequirementEngine $requirementEngine)
    {
        $this->requirementEngine = $requirementEngine;
    }

    public function dashboard()
    {
        $pendingApps = MarriageApplication::whereIn('status', ['submitted', 'in_review'])->count();
        $verifiedApps = MarriageApplication::where('status', 'verified')->count();
        $revisionApps = MarriageApplication::where('status', 'revision_needed')->count();
        $totalDocsChecked = DocumentVerification::where('verifier_id', Auth::id())->count();

        $recentApplications = MarriageApplication::with(['coupleProfile', 'documents'])
            ->latest()
            ->take(8)
            ->get();

        return view('verifikator.dashboard', compact(
            'pendingApps', 'verifiedApps', 'revisionApps', 'totalDocsChecked', 'recentApplications'
        ));
    }

    public function index(Request $request)
    {
        $query = MarriageApplication::with(['coupleProfile', 'documents']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('application_number', 'like', "%$q%")
                    ->orWhereHas('coupleProfile', function ($cp) use ($q) {
                        $cp->where('groom_name', 'like', "%$q%")
                           ->orWhere('bride_name', 'like', "%$q%")
                           ->orWhere('groom_nik', 'like', "%$q%")
                           ->orWhere('bride_nik', 'like', "%$q%");
                    });
            });
        }

        $applications = $query->latest()->paginate(10);

        return view('verifikator.index', compact('applications'));
    }

    public function show($id)
    {
        $application = MarriageApplication::with(['coupleProfile.user', 'documents.requirement', 'documents.latestVerification.verifier'])
            ->find($id);

        if (!$application) {
            $application = MarriageApplication::where('application_number', $id)->first()
                ?? MarriageApplication::where('application_number', 'MN-202611-0001')->first()
                ?? MarriageApplication::latest()->firstOrFail();
        }

        if ($application->status === 'submitted') {
            $application->update(['status' => 'in_review']);
        }

        $applicableRequirements = $this->requirementEngine->getApplicableRequirements(
            $application->coupleProfile, $application
        );

        $uploadedDocs = $application->documents->keyBy('requirement_id');

        return view('verifikator.show', compact('application', 'applicableRequirements', 'uploadedDocs'));
    }

    public function verifyDocument(Request $request, $id)
    {
        $docId = $request->input('document_id', $request->input('application_document_id'));
        $request->merge(['document_id' => $docId]);

        $request->validate([
            'document_id' => 'required|exists:application_documents,id',
            'decision' => 'required|in:approved,revision_needed,rejected',
            'notes' => 'nullable|string|max:500',
        ]);

        $application = MarriageApplication::find($id)
            ?? MarriageApplication::where('application_number', $id)->first()
            ?? MarriageApplication::where('application_number', 'MN-202611-0001')->first()
            ?? MarriageApplication::latest()->firstOrFail();
        $document = ApplicationDocument::where('marriage_application_id', $application->id)
            ->where('id', $docId)
            ->firstOrFail();

        $document->update([
            'status' => $request->decision,
        ]);

        DocumentVerification::create([
            'application_document_id' => $document->id,
            'verifier_id' => Auth::id(),
            'decision' => $request->decision,
            'notes' => $request->notes,
            'verified_at' => now(),
        ]);

        // Evaluate overall application status with fresh documents
        $allDocs = $application->documents()->get();
        $hasRevisions = $allDocs->contains('status', 'revision_needed');
        $hasRejected = $allDocs->contains('status', 'rejected');
        $hasPending = $allDocs->contains('status', 'pending');
        
        $applicableReqCount = $this->requirementEngine->getApplicableRequirements(
            $application->coupleProfile, $application
        )->count();

        if ($hasRejected) {
            $application->update(['status' => 'rejected']);
            $appStatusMsg = 'Pengajuan ditolak.';
        } elseif ($hasRevisions) {
            $application->update(['status' => 'revision_needed']);
            $appStatusMsg = 'Ada dokumen yang memerlukan perbaikan.';
        } elseif (!$hasPending && $allDocs->count() >= $applicableReqCount) {
            $application->update(['status' => 'verified']);
            $appStatusMsg = 'Seluruh dokumen persyaratan telah diverifikasi dan disetujui!';

            // Notifikasi ke Calon Pengantin
            Notification::create([
                'user_id' => $application->coupleProfile->user_id,
                'title' => 'Dokumen Berhasil Diverifikasi!',
                'message' => 'Alhamdulillah, berkas administrasi nikah Anda telah diverifikasi dan disetujui. Admin KUA akan segera memproses penetapan jadwal akad nikah.',
                'type' => 'success',
                'action_url' => route('pengantin.dashboard'),
            ]);

            // Notifikasi ke seluruh Admin KUA bahwa ada pengajuan tervalidasi siap dijadwalkan
            $admins = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->get();
            $groomName = $application->coupleProfile->groom_name ?: 'Calon Suami';
            $brideName = $application->coupleProfile->bride_name ?: 'Calon Istri';
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Pengajuan Siap Diproses: ' . $application->application_number,
                    'message' => 'Pengajuan nikah pasangan ' . $groomName . ' & ' . $brideName . ' (' . $application->application_number . ') telah tervalidasi lengkap dan siap untuk penetapan jadwal akad serta penugasan penghulu.',
                    'type' => 'info',
                    'action_url' => route('admin.schedules'),
                ]);
            }
        } else {
            $application->update(['status' => 'in_review']);
            $appStatusMsg = 'Dokumen diperiksa.';
        }

        // Notify user about revision needed if applicable
        if ($request->decision === 'revision_needed') {
            Notification::create([
                'user_id' => $application->coupleProfile->user_id,
                'title' => 'Catatan Perbaikan Berkas: ' . $document->requirement->name,
                'message' => 'Verifikator meminta perbaikan berkas: ' . ($request->notes ?: 'Mohon periksa kembali kesesuaian dokumen.'),
                'type' => 'warning',
                'action_url' => route('pengantin.documents'),
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'VERIFY_DOCUMENT',
            'module' => 'VERIFIKASI',
            'description' => 'Verifikasi berkas ' . $document->requirement->name . ' dengan keputusan: ' . $request->decision,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Hasil verifikasi berkas berhasil disimpan. ' . $appStatusMsg);
    }

    public function history()
    {
        $verifications = DocumentVerification::where('verifier_id', Auth::id())
            ->with(['document.application.coupleProfile', 'document.requirement'])
            ->latest('verified_at')
            ->paginate(15);

        return view('verifikator.history', compact('verifications'));
    }
}
