<?php

namespace App\Http\Controllers\Officiant;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Notification;
use App\Models\Officiant;
use App\Models\OfficiantAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfficiantController extends Controller
{
    public function dashboard()
    {
        $officiant = Officiant::where('user_id', Auth::id())->firstOrFail();

        $upcomingAssignments = OfficiantAssignment::where('officiant_id', $officiant->id)
            ->whereHas('schedule', function ($q) {
                $q->where('scheduled_date', '>=', now()->toDateString())
                  ->whereIn('status', ['scheduled', 'in_progress', 'ready', 'rescheduled']);
            })
            ->with(['schedule.application.coupleProfile'])
            ->join('marriage_schedules', 'officiant_assignments.marriage_schedule_id', '=', 'marriage_schedules.id')
            ->orderBy('marriage_schedules.scheduled_date', 'asc')
            ->orderBy('marriage_schedules.scheduled_time', 'asc')
            ->select('officiant_assignments.*')
            ->take(5)
            ->get();

        $stats = [
            'total_assigned' => OfficiantAssignment::where('officiant_id', $officiant->id)->count(),
            'pending_confirm' => OfficiantAssignment::where('officiant_id', $officiant->id)->where('status', 'assigned')->count(),
            'ready' => OfficiantAssignment::where('officiant_id', $officiant->id)->whereIn('status', ['accepted', 'ready'])->count(),
            'completed' => OfficiantAssignment::where('officiant_id', $officiant->id)->where('status', 'completed')->count(),
        ];

        return view('penghulu.dashboard', compact('officiant', 'upcomingAssignments', 'stats'));
    }

    public function schedules(Request $request)
    {
        $officiant = Officiant::with('user')->where('user_id', Auth::id())->firstOrFail();

        $baseQuery = OfficiantAssignment::where('officiant_id', $officiant->id)
            ->with(['schedule.application.coupleProfile']);

        if ($request->filled('q')) {
            $q = trim($request->q);
            $baseQuery->whereHas('schedule', function ($sched) use ($q) {
                $sched->where('location_name', 'like', "%{$q}%")
                    ->orWhereHas('application', function ($app) use ($q) {
                        $app->where('application_number', 'like', "%{$q}%")
                            ->orWhereHas('coupleProfile', function ($cp) use ($q) {
                                $cp->where('groom_name', 'like', "%{$q}%")
                                   ->orWhere('bride_name', 'like', "%{$q}%")
                                   ->orWhere('groom_nik', 'like', "%{$q}%")
                                   ->orWhere('bride_nik', 'like', "%{$q}%");
                            });
                    });
            });
        }

        if ($request->filled('date')) {
            $baseQuery->whereHas('schedule', function ($q) use ($request) {
                $q->whereDate('scheduled_date', $request->date);
            });
        }

        // Statistik keseluruhan penghulu untuk 4 kartu ringkasan atas (real DB)
        $allOfficiantQuery = OfficiantAssignment::where('officiant_id', $officiant->id);
        $overallStats = [
            'all' => (clone $allOfficiantQuery)->count(),
            'assigned' => (clone $allOfficiantQuery)->where('status', 'assigned')->count(),
            'accepted' => (clone $allOfficiantQuery)->whereIn('status', ['accepted', 'ready'])->count(),
            'completed' => (clone $allOfficiantQuery)->where('status', 'completed')->count(),
            'this_month' => (clone $allOfficiantQuery)
                ->whereMonth('assigned_at', now()->month)
                ->whereYear('assigned_at', now()->year)
                ->count(),
        ];

        // Hitung jumlah agenda sesuai kategori & kriteria pencarian aktif
        $counts = [
            'all' => (clone $baseQuery)->count(),
            'assigned' => (clone $baseQuery)->where('officiant_assignments.status', 'assigned')->count(),
            'accepted' => (clone $baseQuery)->whereIn('officiant_assignments.status', ['accepted', 'ready'])->count(),
            'completed' => (clone $baseQuery)->where('officiant_assignments.status', 'completed')->count(),
        ];

        $query = clone $baseQuery;

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'accepted') {
                $query->whereIn('officiant_assignments.status', ['accepted', 'ready']);
            } elseif (in_array($status, ['assigned', 'ready', 'completed', 'declined'])) {
                $query->where('officiant_assignments.status', $status);
            }
        }

        $assignments = $query->join('marriage_schedules', 'officiant_assignments.marriage_schedule_id', '=', 'marriage_schedules.id')
            ->orderBy('marriage_schedules.scheduled_date', 'desc')
            ->orderBy('marriage_schedules.scheduled_time', 'asc')
            ->select('officiant_assignments.*')
            ->paginate(10)
            ->withQueryString();

        return view('penghulu.schedules', compact('assignments', 'officiant', 'counts', 'overallStats'));
    }

    public function scheduleDetail($id)
    {
        $officiant = Officiant::with('user')->where('user_id', Auth::id())->firstOrFail();
        $assignment = OfficiantAssignment::where('officiant_id', $officiant->id)
            ->where('id', $id)
            ->with(['schedule.application.coupleProfile', 'schedule.admin', 'officiant.user'])
            ->firstOrFail();

        $appNumber = $assignment->schedule?->application?->application_number;
        $scheduleHistory = ActivityLog::whereIn('module', ['JADWAL', 'PENGHULU'])
            ->where(function ($q) use ($assignment, $appNumber) {
                if ($appNumber) {
                    $q->where('description', 'like', "%{$appNumber}%");
                }
                $q->orWhere('description', 'like', "%ID {$assignment->id}%");
            })
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('penghulu.schedule_detail', compact('assignment', 'scheduleHistory'));
    }

    public function confirmAssignment(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,ready,declined',
            'decline_reason' => 'required_if:status,declined|nullable|string|max:500',
        ], [
            'decline_reason.required_if' => 'Alasan penolakan tugas wajib diisi bila tidak dapat hadir.',
        ]);

        $officiant = Officiant::where('user_id', Auth::id())->firstOrFail();
        $assignment = OfficiantAssignment::where('officiant_id', $officiant->id)
            ->where('id', $id)
            ->with(['schedule.application.coupleProfile', 'schedule.admin'])
            ->firstOrFail();

        if ($assignment->status === 'completed') {
            return back()->with('error', 'Penugasan yang sudah terlaksana tidak dapat diubah status konfirmasinya.');
        }

        $assignment->update([
            'status' => $request->status,
            'decline_reason' => $request->status === 'declined' ? $request->decline_reason : null,
            'responded_at' => now(),
        ]);

        // If ready or accepted, synchronize schedule status
        if ($request->status === 'ready') {
            $assignment->schedule->update(['status' => 'ready']);
        } elseif ($request->status === 'accepted' && $assignment->schedule->status === 'rescheduled') {
            $assignment->schedule->update(['status' => 'scheduled']);
        }

        $appNumber = $assignment->schedule->application->application_number;
        $groomName = $assignment->schedule->application->coupleProfile?->groom_name ?: 'Calon Suami';
        $brideName = $assignment->schedule->application->coupleProfile?->bride_name ?: 'Calon Istri';
        $coupleUser = $assignment->schedule->application->coupleProfile?->user_id;

        $statusText = match($request->status) {
            'ready' => 'SIAP MELAKSANAKAN AKAD',
            'accepted' => 'MENYETUJUI PENUGASAN',
            'declined' => 'MENOLAK PENUGASAN',
            default => strtoupper($request->status),
        };

        // Notify Admin KUA
        $adminIds = \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'admin'))
            ->pluck('id')
            ->push($assignment->schedule->admin_id)
            ->filter()
            ->unique();

        foreach ($adminIds as $adminId) {
            Notification::create([
                'user_id' => $adminId,
                'title' => 'Respon Penugasan Penghulu: ' . $appNumber,
                'message' => 'Penghulu ' . Auth::user()->name . ' telah ' . $statusText . ' untuk akad nikah ' . $groomName . ' & ' . $brideName . ' (' . $appNumber . ')' . ($request->status === 'declined' ? '. Alasan: ' . $request->decline_reason . ' — Mohon segera lakukan penugasan ulang.' : '.'),
                'type' => $request->status === 'declined' ? 'danger' : 'success',
                'action_url' => route('admin.schedules'),
            ]);
        }

        // Notify Couple
        if ($coupleUser) {
            if ($request->status === 'ready') {
                Notification::create([
                    'user_id' => $coupleUser,
                    'title' => 'Penghulu Siap Bertugas!',
                    'message' => 'Penghulu ' . Auth::user()->name . ' menyatakan telah siap memimpin prosesi ijab qabul pada hari pelaksanaan akad Anda.',
                    'type' => 'success',
                    'action_url' => route('pengantin.dashboard'),
                ]);
            } elseif ($request->status === 'accepted') {
                Notification::create([
                    'user_id' => $coupleUser,
                    'title' => 'Penghulu Akad Ditetapkan',
                    'message' => 'Penghulu ' . Auth::user()->name . ' telah mengonfirmasi kesediaan bertugas pada jadwal akad nikah Anda.',
                    'type' => 'success',
                    'action_url' => route('pengantin.dashboard'),
                ]);
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'CONFIRM_ASSIGNMENT',
            'module' => 'PENGHULU',
            'description' => 'Penghulu mengonfirmasi penugasan ' . $appNumber . ' (ID ' . $assignment->id . '): ' . $statusText . ($request->status === 'declined' ? ' — Alasan: ' . $request->decline_reason : ''),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Konfirmasi penugasan berhasil disimpan dan disinkronisasi ke Admin KUA.');
    }

    public function updateExecutionStatus(Request $request, $id)
    {
        $request->validate([
            'execution_status' => 'required|in:completed,cancelled',
            'field_notes' => 'required|string|max:1000',
        ], [
            'field_notes.required' => 'Catatan lapangan atau berita acara akad wajib diisi.',
        ]);

        $officiant = Officiant::where('user_id', Auth::id())->firstOrFail();
        $assignment = OfficiantAssignment::where('officiant_id', $officiant->id)
            ->where('id', $id)
            ->with(['schedule.application.coupleProfile'])
            ->firstOrFail();

        if (!in_array($assignment->status, ['accepted', 'ready']) && $request->execution_status === 'completed') {
            return back()->with('error', 'Penghulu harus menerima/mengonfirmasi penugasan terlebih dahulu sebelum menyelesaikan berita acara akad.');
        }

        $assignmentStatus = $request->execution_status === 'completed' ? 'completed' : 'declined';
        $assignment->update([
            'status' => $assignmentStatus,
            'field_notes' => $request->field_notes,
        ]);

        $assignment->schedule->update([
            'status' => $request->execution_status,
        ]);

        if ($request->execution_status === 'completed') {
            $assignment->schedule->application->update([
                'status' => 'completed',
            ]);
        }

        $appNumber = $assignment->schedule->application->application_number;
        $groomName = $assignment->schedule->application->coupleProfile?->groom_name ?: 'Calon Suami';
        $brideName = $assignment->schedule->application->coupleProfile?->bride_name ?: 'Calon Istri';
        $coupleUser = $assignment->schedule->application->coupleProfile?->user_id;

        // Notify Admin KUA
        Notification::create([
            'user_id' => $assignment->schedule->admin_id,
            'title' => ($request->execution_status === 'completed' ? 'Akad Selesai Terlaksana: ' : 'Akad Dibatalkan di Lapangan: ') . $appNumber,
            'message' => 'Penghulu ' . Auth::user()->name . ' telah memperbarui status pelaksanaan akad ' . $groomName . ' & ' . $brideName . '. Catatan berita acara: ' . $request->field_notes,
            'type' => $request->execution_status === 'completed' ? 'success' : 'danger',
            'action_url' => route('admin.schedules'),
        ]);

        // Notify Calon Pengantin
        if ($coupleUser && $request->execution_status === 'completed') {
            Notification::create([
                'user_id' => $coupleUser,
                'title' => 'Akad Nikah Selesai: Selamat!',
                'message' => 'Alhamdulillah, prosesi akad nikah Anda telah selesai dipimpin oleh Penghulu ' . Auth::user()->name . ' dan sah secara syariat agama serta hukum negara. Semoga menjadi keluarga yang sakinah, mawaddah, warahmah.',
                'type' => 'success',
                'action_url' => route('pengantin.dashboard'),
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_EXECUTION_STATUS',
            'module' => 'PENGHULU',
            'description' => 'Memperbarui status pelaksanaan akad ' . $appNumber . ' menjadi: ' . $request->execution_status,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Status pelaksanaan akad nikah berhasil disimpan dan disinkronkan!');
    }

    public function profile()
    {
        $officiant = Officiant::with('user')->where('user_id', Auth::id())->firstOrFail();
        $stats = [
            'total' => OfficiantAssignment::where('officiant_id', $officiant->id)->count(),
            'completed' => OfficiantAssignment::where('officiant_id', $officiant->id)->where('status', 'completed')->count(),
            'active' => OfficiantAssignment::where('officiant_id', $officiant->id)->whereIn('status', ['assigned', 'accepted', 'ready'])->count(),
        ];

        return view('penghulu.profile', compact('officiant', 'stats'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'phone_number' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:100',
            'is_available' => 'required|boolean',
        ], [
            'name.required' => 'Nama lengkap penghulu wajib diisi.',
        ]);

        $user = Auth::user();
        $officiant = Officiant::where('user_id', $user->id)->firstOrFail();

        $user->update([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
        ]);

        $officiant->update([
            'specialization' => $request->specialization,
            'is_available' => $request->boolean('is_available'),
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'UPDATE_PROFILE',
            'module' => 'PENGHULU',
            'description' => 'Penghulu memperbarui profil dan status ketersediaan (' . ($officiant->is_available ? 'Tersedia' : 'Cuti/Nonaktif') . ').',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Profil penghulu dan status ketersediaan tugas berhasil diperbarui.');
    }

    public function reports(Request $request)
    {
        $officiant = Officiant::with('user')->where('user_id', Auth::id())->firstOrFail();

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = OfficiantAssignment::where('officiant_id', $officiant->id)
            ->with(['schedule.application.coupleProfile']);

        if ($startDate) {
            $query->whereHas('schedule', fn($q) => $q->whereDate('scheduled_date', '>=', $startDate));
        }
        if ($endDate) {
            $query->whereHas('schedule', fn($q) => $q->whereDate('scheduled_date', '<=', $endDate));
        }

        $allItems = (clone $query)->get();
        $stats = [
            'total' => $allItems->count(),
            'completed' => $allItems->where('status', 'completed')->count(),
            'pending' => $allItems->where('status', 'assigned')->count(),
            'accepted' => $allItems->whereIn('status', ['accepted', 'ready'])->count(),
            'declined' => $allItems->where('status', 'declined')->count(),
            'di_kua' => $allItems->filter(fn($a) => $a->schedule?->application?->venue_type === 'di_kua')->count(),
            'luar_kua' => $allItems->filter(fn($a) => $a->schedule?->application?->venue_type === 'luar_kua')->count(),
        ];

        $assignments = $query->join('marriage_schedules', 'officiant_assignments.marriage_schedule_id', '=', 'marriage_schedules.id')
            ->orderBy('marriage_schedules.scheduled_date', 'desc')
            ->orderBy('marriage_schedules.scheduled_time', 'asc')
            ->select('officiant_assignments.*')
            ->paginate(15)
            ->withQueryString();

        return view('penghulu.reports', compact('officiant', 'assignments', 'stats', 'startDate', 'endDate'));
    }
}
