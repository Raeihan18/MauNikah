<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\WeddingTheme;
use App\Services\SystemResetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $appStats = [
            'total' => \App\Models\MarriageApplication::count(),
            'new' => \App\Models\MarriageApplication::where('status', 'submitted')->count(),
            'in_review' => \App\Models\MarriageApplication::where('status', 'in_review')->count(),
            'revision_needed' => \App\Models\MarriageApplication::where('status', 'revision_needed')->count(),
            'verified' => \App\Models\MarriageApplication::where('status', 'verified')->count(),
            'waiting_schedule' => \App\Models\MarriageApplication::where('status', 'verified')->doesntHave('schedule')->count(),
            'scheduled' => \App\Models\MarriageApplication::where(function($q) {
                $q->where('status', 'scheduled')->orWhereHas('schedule');
            })->where('status', '!=', 'completed')->count(),
            'completed' => \App\Models\MarriageApplication::where('status', 'completed')
                ->orWhereHas('schedule', fn($s) => $s->where('status', 'completed'))->count(),
        ];

        $scheduleQuery = \App\Models\MarriageSchedule::with(['application.coupleProfile', 'assignment.officiant.user', 'admin']);

        if ($request->filled('q')) {
            $q = $request->q;
            $scheduleQuery->where(function ($sub) use ($q) {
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
            $scheduleQuery->whereDate('scheduled_date', $request->date);
        }

        if ($request->filled('status')) {
            $scheduleQuery->where('status', $request->status);
        }

        $monitoredSchedules = $scheduleQuery->orderBy('scheduled_date', 'desc')
            ->orderBy('scheduled_time', 'asc')
            ->paginate(10, ['*'], 'schedules_page')
            ->withQueryString();

        $officiantMonitoring = \App\Models\Officiant::with(['user', 'assignments.schedule.application.coupleProfile'])->get()->map(function ($off) {
            $assignments = $off->assignments;
            $upcoming = $assignments->filter(function ($a) {
                return $a->schedule && $a->schedule->scheduled_date >= now()->toDateString() && in_array($a->schedule->status, ['scheduled', 'in_progress', 'ready']);
            });

            return (object) [
                'id' => $off->id,
                'name' => $off->user->name,
                'nip' => $off->nip,
                'assigned_kua' => $off->assigned_kua,
                'is_available' => $off->is_available,
                'total_assigned' => $assignments->count(),
                'upcoming_count' => $upcoming->count(),
                'pending_confirm' => $assignments->where('status', 'assigned')->count(),
                'ready_count' => $assignments->whereIn('status', ['accepted', 'ready'])->count(),
                'completed_count' => $assignments->where('status', 'completed')->count(),
                'latest_assignment' => $assignments->sortByDesc('created_at')->first(),
            ];
        });

        $stats = [
            'total_users' => User::count(),
            'total_brides' => User::whereHas('roles', fn($q) => $q->where('name', 'calon_pengantin'))->count(),
            'total_officials' => User::whereHas('roles', fn($q) => $q->whereIn('name', ['penghulu', 'verifikator', 'admin']))->count(),
            'total_themes' => WeddingTheme::count(),
            'recent_logs' => ActivityLog::with('user')->latest()->take(6)->get(),
        ];

        return view('superadmin.dashboard', compact('stats', 'appStats', 'monitoredSchedules', 'officiantMonitoring'));
    }

    public function users(Request $request)
    {
        $query = User::with('roles');

        if ($request->filled('role')) {
            $query->whereHas('roles', fn($q) => $q->where('name', $request->role));
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%$q%")
                    ->orWhere('email', 'like', "%$q%")
                    ->orWhere('phone_number', 'like', "%$q%");
            });
        }

        $users = $query->latest()->paginate(10);
        $roles = Role::all();

        return view('superadmin.users', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users',
            'phone_number' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        $user->assignRole($request->role);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATE_USER',
            'module' => 'SUPERADMIN',
            'description' => 'Membuat akun baru: ' . $user->name . ' (' . $request->role . ')',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'TOGGLE_USER_STATUS',
            'module' => 'SUPERADMIN',
            'description' => 'Mengubah status aktif akun ' . $user->name . ' menjadi: ' . ($user->is_active ? 'Aktif' : 'Nonaktif'),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'Status akun pengguna berhasil diperbarui.');
    }

    public function resetUserPassword(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|string|min:8',
        ]);

        $user = User::findOrFail($id);
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password pengguna ' . $user->name . ' berhasil direset.');
    }

    public function roles()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all()->groupBy('module');

        return view('superadmin.roles', compact('roles', 'permissions'));
    }

    public function themes()
    {
        $themes = WeddingTheme::latest()->paginate(10);
        return view('superadmin.themes', compact('themes'));
    }

    public function toggleThemeStatus($id)
    {
        $theme = WeddingTheme::findOrFail($id);
        $theme->is_active = !$theme->is_active;
        $theme->save();

        return back()->with('success', 'Status tema undangan berhasil diperbarui.');
    }

    public function settings()
    {
        return view('superadmin.settings');
    }

    public function showResetForm(SystemResetService $resetService)
    {
        $stats = $resetService->getOperationalStats();
        $totalRecords = array_sum($stats);

        return view('superadmin.reset', compact('stats', 'totalRecords'));
    }

    public function executeReset(Request $request, SystemResetService $resetService)
    {
        $request->validate([
            'confirmation_phrase' => 'required|string',
        ]);

        if (trim($request->confirmation_phrase) !== 'RESET SELURUH DATA MAUNIKAH') {
            return back()->withInput()->with('error', 'Frasa konfirmasi tidak sesuai! Ketik "RESET SELURUH DATA MAUNIKAH" persis sama untuk melanjutkan.');
        }

        $statsBefore = $resetService->executeReset(
            Auth::user(),
            $request->ip(),
            $request->userAgent()
        );

        return redirect()->route('superadmin.settings.reset')->with('success', 'Seluruh data operasional sistem MauNikah berhasil dibersihkan dan direset ke kondisi awal.');
    }

    public function logs(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('action', 'like', "%$q%")
                    ->orWhere('description', 'like', "%$q%")
                    ->orWhere('ip_address', 'like', "%$q%");
            });
        }

        $logs = $query->latest()->paginate(20);
        $modules = ActivityLog::distinct()->pluck('module');

        return view('superadmin.logs', compact('logs', 'modules'));
    }
}
