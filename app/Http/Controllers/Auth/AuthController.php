<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CoupleProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->with('error', 'Akun Anda dinonaktifkan. Silakan hubungi Administrator.');
            }

            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'LOGIN',
                'module' => 'AUTH',
                'description' => 'User ' . $user->name . ' berhasil masuk ke sistem.',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return $this->redirectBasedOnRole($user)->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|string|email|max:150|unique:users',
            'phone_number' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            'phone_number.required' => 'Nomor telepon/WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        $user->assignRole('calon_pengantin');

        // Create initial couple profile
        CoupleProfile::create([
            'user_id' => $user->id,
            'groom_nik' => '',
            'groom_name' => $validated['name'],
            'groom_nickname' => '',
            'groom_birth_place' => '',
            'groom_birth_date' => now()->subYears(25)->toDateString(),
            'groom_gender' => 'Laki-laki',
            'groom_religion' => 'Islam',
            'groom_marital_status' => 'jejaka',
            'groom_job' => '',
            'groom_education' => '',
            'groom_citizenship' => 'WNI',
            'groom_phone' => $validated['phone_number'] ?? '',
            'groom_email' => $validated['email'] ?? '',
            'groom_address' => '',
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
            'guardian_type' => 'nasab',
        ]);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'REGISTER',
            'module' => 'AUTH',
            'description' => 'Pendaftaran akun calon pengantin baru: ' . $user->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        Auth::login($user);

        return redirect()->route('pengantin.dashboard')->with('success', 'Akun berhasil dibuat! Silakan lengkapi biodata calon pengantin.');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'LOGOUT',
                'module' => 'AUTH',
                'description' => 'User ' . Auth::user()->name . ' keluar dari sistem.',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Anda telah berhasil keluar.');
    }

    public function redirectBasedOnRole(User $user)
    {
        if ($user->hasRole('super_admin')) {
            return redirect()->route('superadmin.dashboard');
        }
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->hasRole('verifikator')) {
            return redirect()->route('verifikator.dashboard');
        }
        if ($user->hasRole('penghulu')) {
            return redirect()->route('penghulu.dashboard');
        }
        return redirect()->route('pengantin.dashboard');
    }

    public function notifications(Request $request)
    {
        $user = Auth::user();
        $query = $user->notifications()->latest();

        if ($request->filled('filter') && $request->filter === 'unread') {
            $query->where('is_read', false);
        }

        $notifications = $query->paginate(15)->withQueryString();
        $unreadCount = $user->notifications()->where('is_read', false)->count();

        return view('common.notifications', compact('notifications', 'unreadCount'));
    }

    public function markNotificationsRead(Request $request)
    {
        if (Auth::check()) {
            Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);
        }

        return back()->with('success', 'Seluruh notifikasi telah ditandai dibaca.');
    }
}
