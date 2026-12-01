<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Banner;
use App\Models\CoupleProfile;
use App\Models\Guide;
use App\Models\MarriageApplication;
use App\Models\MarriageSchedule;
use App\Models\MassWeddingEvent;
use App\Models\MassWeddingRegistration;
use App\Models\Notification;
use App\Models\Officiant;
use App\Models\OfficiantAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_applicants' => MarriageApplication::count(),
            'waiting_schedule' => MarriageApplication::where('status', 'verified')->doesntHave('schedule')->count(),
            'scheduled_this_month' => MarriageSchedule::whereMonth('scheduled_date', now()->month)->count(),
            'total_officiants' => Officiant::where('is_available', true)->count(),
            'total_mass_participants' => MassWeddingRegistration::count(),
        ];

        $verifiedNeedingSchedule = MarriageApplication::where('status', 'verified')
            ->doesntHave('schedule')
            ->with('coupleProfile')
            ->take(5)
            ->get();

        $recentSchedules = MarriageSchedule::with(['application.coupleProfile', 'assignment.officiant.user'])
            ->latest('scheduled_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'verifiedNeedingSchedule', 'recentSchedules'));
    }

    public function couples(Request $request)
    {
        $query = MarriageApplication::with(['coupleProfile.user', 'schedule.assignment.officiant.user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('application_number', 'like', "%$q%")
                    ->orWhereHas('coupleProfile', function ($cp) use ($q) {
                        $cp->where('groom_name', 'like', "%$q%")
                            ->orWhere('bride_name', 'like', "%$q%");
                    });
            });
        }

        $applications = $query->latest()->paginate(10);

        return view('admin.couples', compact('applications'));
    }

    public function schedules(Request $request)
    {
        $query = MarriageSchedule::with(['application.coupleProfile.user', 'assignment.officiant.user', 'admin']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('application', function ($app) use ($q) {
                    $app->where('application_number', 'like', "%$q%")
                        ->orWhereHas('coupleProfile', function ($cp) use ($q) {
                            $cp->where('groom_name', 'like', "%$q%")
                                ->orWhere('bride_name', 'like', "%$q%")
                                ->orWhere('groom_nik', 'like', "%$q%")
                                ->orWhere('bride_nik', 'like', "%$q%");
                        });
                })->orWhere('location_name', 'like', "%$q%")
                    ->orWhereHas('assignment.officiant.user', function ($u) use ($q) {
                        $u->where('name', 'like', "%$q%");
                    });
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('scheduled_date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $schedules = $query->orderBy('scheduled_date', 'asc')->orderBy('scheduled_time', 'asc')->paginate(10)->withQueryString();

        $verifiedApplications = MarriageApplication::where('status', 'verified')
            ->doesntHave('schedule')
            ->with(['coupleProfile.user'])
            ->latest('submitted_at')
            ->get();

        $officiants = Officiant::where('is_available', true)->with('user')->get();

        return view('admin.schedules', compact('schedules', 'verifiedApplications', 'officiants'));
    }

    protected function checkOfficiantConflict($officiantId, $scheduledDate, $scheduledTime, $excludeScheduleId = null): ?string
    {
        $officiant = Officiant::with('user')->find($officiantId);
        if (!$officiant) {
            return 'Penghulu tidak ditemukan.';
        }

        $proposedTime = Carbon::parse($scheduledTime);

        $existingSchedules = MarriageSchedule::where('scheduled_date', $scheduledDate)
            ->where('status', '!=', 'cancelled')
            ->when($excludeScheduleId, function ($q) use ($excludeScheduleId) {
                $q->where('id', '!=', $excludeScheduleId);
            })
            ->whereHas('assignment', function ($q) use ($officiantId) {
                $q->where('officiant_id', $officiantId)
                    ->whereIn('status', ['assigned', 'accepted', 'ready']);
            })
            ->with(['application.coupleProfile'])
            ->get();

        foreach ($existingSchedules as $existing) {
            $existingTime = Carbon::parse($existing->scheduled_time);
            $diffMinutes = abs($proposedTime->diffInMinutes($existingTime));
            // KUA operational standard: at least 90 minutes interval for same penghulu
            if ($diffMinutes < 90) {
                $groom = $existing->application?->coupleProfile?->groom_name ?: 'Calon Mempelai';
                $bride = $existing->application?->coupleProfile?->bride_name ?: 'Calon Mempelai';
                $appNum = $existing->application?->application_number ?: '-';
                $formattedTime = substr($existing->scheduled_time, 0, 5);
                return "Benturan Jadwal: Penghulu {$officiant->user->name} telah memiliki jadwal penugasan pada tanggal tersebut pukul {$formattedTime} WIB untuk pasangan {$groom} & {$bride} (No. Registrasi: {$appNum}, Lokasi: {$existing->location_name}). Silakan tentukan jam lain (minimal jeda 90 menit) atau pilih penghulu lain.";
            }
        }

        return null;
    }

    public function storeSchedule(Request $request)
    {
        $request->validate([
            'marriage_application_id' => 'required|exists:marriage_applications,id',
            'officiant_id' => 'required|exists:officiants,id',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'scheduled_time' => 'required',
            'location_name' => 'required|string|max:150',
            'location_address' => 'required|string',
        ]);

        $conflict = $this->checkOfficiantConflict(
            $request->officiant_id,
            $request->scheduled_date,
            $request->scheduled_time
        );

        if ($conflict) {
            return back()->withInput()->withErrors(['officiant_id' => $conflict]);
        }

        $application = MarriageApplication::with('coupleProfile')->findOrFail($request->marriage_application_id);

        $schedule = MarriageSchedule::updateOrCreate(
            ['marriage_application_id' => $application->id],
            [
                'scheduled_date' => $request->scheduled_date,
                'scheduled_time' => $request->scheduled_time,
                'location_name' => $request->location_name,
                'location_address' => $request->location_address,
                'status' => 'scheduled',
                'admin_id' => Auth::id(),
            ]
        );

        // Update application status to 'scheduled'
        $application->update(['status' => 'scheduled']);

        // Assign Officiant
        OfficiantAssignment::updateOrCreate(
            ['marriage_schedule_id' => $schedule->id],
            [
                'officiant_id' => $request->officiant_id,
                'status' => 'assigned',
                'assigned_at' => now(),
            ]
        );

        $officiant = Officiant::with('user')->findOrFail($request->officiant_id);

        // Notify Officiant
        Notification::create([
            'user_id' => $officiant->user_id,
            'title' => 'Tugas Baru: Akad Nikah',
            'message' => 'Anda ditugaskan memimpin akad nikah pasangan ' . ($application->coupleProfile->groom_name ?? 'Mempelai') . ' & ' . ($application->coupleProfile->bride_name ?? 'Mempelai') . ' pada ' . Carbon::parse($request->scheduled_date)->format('d F Y') . ' pukul ' . substr($request->scheduled_time, 0, 5) . ' WIB di ' . $request->location_name,
            'type' => 'info',
            'action_url' => route('penghulu.schedules'),
        ]);

        // Notify Couple
        if ($application->coupleProfile && $application->coupleProfile->user_id) {
            Notification::create([
                'user_id' => $application->coupleProfile->user_id,
                'title' => 'Jadwal Akad Nikah Ditetapkan',
                'message' => 'Jadwal resmi akad nikah Anda telah ditetapkan pada ' . Carbon::parse($request->scheduled_date)->format('d F Y') . ' pukul ' . substr($request->scheduled_time, 0, 5) . ' WIB di ' . $request->location_name . ' dengan Penghulu ' . $officiant->user->name,
                'type' => 'success',
                'action_url' => route('pengantin.dashboard'),
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'SCHEDULE_WEDDING',
            'module' => 'JADWAL',
            'description' => 'Menetapkan jadwal nikah ' . $application->application_number . ' dengan Penghulu ' . $officiant->user->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Jadwal akad nikah dan penugasan penghulu berhasil disimpan!');
    }

    public function updateSchedule(Request $request, $id)
    {
        $request->validate([
            'officiant_id' => 'required|exists:officiants,id',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required',
            'location_name' => 'required|string|max:150',
            'location_address' => 'required|string',
            'status' => 'required|in:scheduled,in_progress,ready,completed,rescheduled,cancelled',
            'reschedule_notes' => 'nullable|string|max:500',
        ]);

        $schedule = MarriageSchedule::with(['application.coupleProfile', 'assignment.officiant.user'])->findOrFail($id);

        if ($request->status !== 'cancelled') {
            $conflict = $this->checkOfficiantConflict(
                $request->officiant_id,
                $request->scheduled_date,
                $request->scheduled_time,
                $schedule->id
            );

            if ($conflict) {
                return back()->withInput()->withErrors(['officiant_id' => $conflict]);
            }
        }

        $oldDate = $schedule->scheduled_date->format('Y-m-d');
        $oldTime = substr($schedule->scheduled_time, 0, 5);
        $oldOfficiantId = $schedule->assignment?->officiant_id;
        $isDateTimeChanged = ($oldDate !== $request->scheduled_date || $oldTime !== substr($request->scheduled_time, 0, 5));
        $isOfficiantChanged = ($oldOfficiantId != $request->officiant_id);

        // Update schedule
        $schedule->update([
            'scheduled_date' => $request->scheduled_date,
            'scheduled_time' => $request->scheduled_time,
            'location_name' => $request->location_name,
            'location_address' => $request->location_address,
            'status' => $request->status,
        ]);

        // Update or reassign officiant
        $newOfficiant = Officiant::with('user')->findOrFail($request->officiant_id);
        if ($schedule->assignment) {
            $assignmentData = [
                'officiant_id' => $request->officiant_id,
            ];
            if ($isOfficiantChanged) {
                $assignmentData['status'] = 'assigned';
                $assignmentData['assigned_at'] = now();
                $assignmentData['responded_at'] = null;
            }
            $schedule->assignment->update($assignmentData);
        } else {
            OfficiantAssignment::create([
                'marriage_schedule_id' => $schedule->id,
                'officiant_id' => $request->officiant_id,
                'status' => 'assigned',
                'assigned_at' => now(),
            ]);
        }

        // If status completed, update application status too
        if ($request->status === 'completed') {
            $schedule->application->update(['status' => 'completed']);
        } elseif ($request->status === 'cancelled') {
            $schedule->application->update(['status' => 'verified']);
        } else {
            $schedule->application->update(['status' => 'scheduled']);
        }

        $appNumber = $schedule->application->application_number;
        $coupleUser = $schedule->application->coupleProfile?->user_id;
        $groomName = $schedule->application->coupleProfile?->groom_name ?: 'Calon Suami';
        $brideName = $schedule->application->coupleProfile?->bride_name ?: 'Calon Istri';

        // Notify old officiant if reassigned
        if ($isOfficiantChanged && $oldOfficiantId) {
            $oldOfficiant = Officiant::find($oldOfficiantId);
            if ($oldOfficiant && $oldOfficiant->user_id) {
                Notification::create([
                    'user_id' => $oldOfficiant->user_id,
                    'title' => 'Pengalihan Tugas Akad: ' . $appNumber,
                    'message' => 'Penugasan akad nikah ' . $groomName . ' & ' . $brideName . ' telah dialihkan ke penghulu lain oleh Admin KUA.',
                    'type' => 'warning',
                    'action_url' => route('penghulu.schedules'),
                ]);
            }
        }

        // Notify new officiant
        Notification::create([
            'user_id' => $newOfficiant->user_id,
            'title' => ($isOfficiantChanged ? 'Tugas Baru: Akad Nikah ' : 'Pembaruan Jadwal Akad: ') . $appNumber,
            'message' => 'Jadwal akad nikah ' . $groomName . ' & ' . $brideName . ' ditetapkan pada ' . Carbon::parse($request->scheduled_date)->format('d F Y') . ' pukul ' . substr($request->scheduled_time, 0, 5) . ' WIB di ' . $request->location_name . ($request->reschedule_notes ? ' (Catatan: ' . $request->reschedule_notes . ')' : ''),
            'type' => 'info',
            'action_url' => route('penghulu.schedules'),
        ]);

        // Notify Calon Pengantin
        if ($coupleUser) {
            Notification::create([
                'user_id' => $coupleUser,
                'title' => 'Pembaruan Jadwal Akad Nikah (' . $appNumber . ')',
                'message' => 'Jadwal akad nikah Anda telah diperbarui menjadi tanggal ' . Carbon::parse($request->scheduled_date)->format('d F Y') . ' pukul ' . substr($request->scheduled_time, 0, 5) . ' WIB di ' . $request->location_name . ' bersama Penghulu ' . $newOfficiant->user->name . ($request->reschedule_notes ? '. Catatan KUA: ' . $request->reschedule_notes : ''),
                'type' => 'warning',
                'action_url' => route('pengantin.dashboard'),
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'UPDATE_SCHEDULE',
            'module' => 'JADWAL',
            'description' => 'Mengubah jadwal nikah ' . $appNumber . ' (Status: ' . $request->status . ', Penghulu: ' . $newOfficiant->user->name . ')',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Perubahan jadwal dan penugasan penghulu berhasil disimpan.');
    }

    public function officials()
    {
        $officiants = Officiant::with('user')->get();
        $verifiers = User::whereHas('roles', fn($q) => $q->where('name', 'verifikator'))->get();

        return view('admin.officials', compact('officiants', 'verifiers'));
    }

    public function toggleOfficiantAvailability($id)
    {
        $officiant = Officiant::findOrFail($id);
        $officiant->is_available = !$officiant->is_available;
        $officiant->save();

        return back()->with('success', 'Status ketersediaan penghulu berhasil diperbarui.');
    }

    public function massWeddings()
    {
        $events = MassWeddingEvent::withCount('registrations')->latest()->paginate(10);
        return view('admin.mass_weddings', compact('events'));
    }

    public function storeMassWedding(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'event_date' => 'required|date|after:today',
            'event_time' => 'required',
            'location_name' => 'required|string|max:150',
            'location_address' => 'required|string',
            'quota' => 'required|integer|min:1',
            'registration_start' => 'required|date',
            'registration_end' => 'required|date|after_or_equal:registration_start',
            'description' => 'required|string',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title) . '-' . time();
        $data['created_by'] = Auth::id();
        $data['status'] = 'open';

        MassWeddingEvent::create($data);

        return back()->with('success', 'Kegiatan nikah massal baru berhasil ditambahkan!');
    }

    public function massWeddingParticipants($id)
    {
        $event = MassWeddingEvent::findOrFail($id);
        $registrations = MassWeddingRegistration::where('mass_wedding_event_id', $event->id)
            ->with(['coupleProfile.user'])
            ->latest()
            ->paginate(15);

        return view('admin.mass_wedding_participants', compact('event', 'registrations'));
    }

    public function updateMassRegistrationStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $reg = MassWeddingRegistration::findOrFail($id);
        $reg->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        Notification::create([
            'user_id' => $reg->coupleProfile->user_id,
            'title' => 'Status Seleksi Nikah Massal: ' . ucfirst($request->status),
            'message' => 'Status pendaftaran Anda pada kegiatan ' . $reg->event->title . ' adalah: ' . ($request->status === 'approved' ? 'LOLOS SELEKSI' : 'DITOLAK') . '. Catatan: ' . ($request->admin_notes ?: '-'),
            'type' => $request->status === 'approved' ? 'success' : 'danger',
            'action_url' => route('pengantin.dashboard'),
        ]);

        return back()->with('success', 'Status pendaftaran peserta nikah massal berhasil diperbarui.');
    }

    public function banners()
    {
        $banners = Banner::orderBy('sort_order')->paginate(10);
        return view('admin.banners', compact('banners'));
    }

    public function storeBanner(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'image_url' => 'required|string',
            'link_url' => 'nullable|string',
            'position' => 'required|in:home_hero,mass_wedding,announcement',
            'sort_order' => 'required|integer',
        ]);

        Banner::create($request->all());

        return back()->with('success', 'Banner berhasil ditambahkan!');
    }

    public function guides()
    {
        $guides = Guide::orderBy('order_index')->paginate(10);
        return view('admin.guides', compact('guides'));
    }

    public function storeGuide(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:60',
            'content' => 'required|string',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);
        $data['author_id'] = Auth::id();
        $data['is_published'] = true;

        Guide::create($data);

        return back()->with('success', 'Panduan nikah berhasil ditambahkan!');
    }

    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $applications = MarriageApplication::whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay(),
        ])
            ->with(['coupleProfile', 'schedule.assignment.officiant.user'])
            ->get();

        $stats = [
            'total' => $applications->count(),
            'verified' => $applications->where('status', 'verified')->count(),
            'di_kua' => $applications->where('venue_type', 'di_kua')->count(),
            'luar_kua' => $applications->where('venue_type', 'luar_kua')->count(),
        ];

        return view('admin.reports', compact('applications', 'stats', 'startDate', 'endDate'));
    }

    public function sendBroadcast(Request $request)
    {
        $request->validate([
            'target_role' => 'required|string',
            'title' => 'required|string|max:150',
            'message' => 'required|string|max:1000',
            'type' => 'required|in:info,success,warning,danger',
        ]);

        if ($request->target_role === 'all') {
            $users = User::where('is_active', true)->get();
        } else {
            $users = User::whereHas('roles', fn($q) => $q->where('name', $request->target_role))->get();
        }

        foreach ($users as $u) {
            Notification::create([
                'user_id' => $u->id,
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
            ]);
        }

        return back()->with('success', 'Pesan notifikasi berhasil disiarkan kepada ' . $users->count() . ' pengguna.');
    }
}
