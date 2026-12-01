<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BrideGroom\BrideGroomController;
use App\Http\Controllers\Officiant\OfficiantController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\Verifier\VerifierController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Guest / Pengunjung Umum)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/panduan', [HomeController::class, 'guides'])->name('public.guides');
Route::get('/panduan/{slug}', [HomeController::class, 'guideDetail'])->name('public.guide_detail');
Route::get('/nikah-massal', [HomeController::class, 'massWeddingList'])->name('public.mass_weddings');
Route::get('/nikah-massal/{slug}', [HomeController::class, 'massWeddingDetail'])->name('public.mass_wedding_detail');
Route::get('/tema-undangan', [HomeController::class, 'themes'])->name('public.themes');
Route::get('/undangan/{slug}', [HomeController::class, 'invitationShow'])->name('invitation.show');
Route::get('/i/{slug}', [HomeController::class, 'invitationShow'])->name('invitation.short');
Route::post('/undangan/{slug}/wish', [HomeController::class, 'storeWish'])->name('invitation.wish');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/notifikasi', [AuthController::class, 'notifications'])->name('notifications.index')->middleware('auth');
Route::post('/notifikasi/mark-read', [AuthController::class, 'markNotificationsRead'])->name('notifications.mark_read')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Calon Pengantin Portal
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:calon_pengantin'])->prefix('pengantin')->name('pengantin.')->group(function () {
    Route::get('/dashboard', [BrideGroomController::class, 'dashboard'])->name('dashboard');
    
    // Biodata Pasangan & Wali
    Route::get('/profile', [BrideGroomController::class, 'showProfileForm'])->name('profile');
    Route::post('/profile', [BrideGroomController::class, 'updateProfile'])->name('profile.update');
    
    // Rencana Akad & Lokasi
    Route::get('/application', [BrideGroomController::class, 'showApplicationForm'])->name('application');
    Route::post('/application', [BrideGroomController::class, 'updateApplication'])->name('application.update');
    
    // Dokumen & Checklist Otomatis
    Route::get('/dokumen', [BrideGroomController::class, 'showDocuments'])->name('documents');
    Route::post('/dokumen/upload', [BrideGroomController::class, 'uploadDocument'])->name('documents.upload');
    Route::delete('/dokumen/{id}', [BrideGroomController::class, 'deleteDocument'])->name('documents.delete');
    Route::get('/dokumen/{id}/download', [BrideGroomController::class, 'downloadDocument'])->name('documents.download');
    Route::get('/dokumen/cetak-checklist', [BrideGroomController::class, 'printChecklist'])->name('documents.print');
    
    // Undangan Online Builder & Album
    Route::get('/undangan', [BrideGroomController::class, 'showInvitationBuilder'])->name('invitation');
    Route::post('/undangan', [BrideGroomController::class, 'updateInvitation'])->name('invitation.update');
    Route::post('/undangan/foto/update', [BrideGroomController::class, 'updatePhotos'])->name('photos.update');
    Route::post('/undangan/album/store', [BrideGroomController::class, 'storeAlbum'])->name('invitation.album.store');
    Route::post('/undangan/album/upload', [BrideGroomController::class, 'uploadAlbumPhotos'])->name('invitation.album.upload');
    Route::delete('/undangan/photo/{id}', [BrideGroomController::class, 'deletePhoto'])->name('invitation.photo.delete');
    Route::post('/undangan/photo/{id}/cover', [BrideGroomController::class, 'setPhotoCover'])->name('invitation.photo.cover');
    Route::delete('/undangan/album/{id}', [BrideGroomController::class, 'deleteAlbum'])->name('invitation.album.delete');
    
    // Nikah Massal & Notifikasi
    Route::post('/nikah-massal/daftar', [BrideGroomController::class, 'submitMassWedding'])->name('mass_wedding.register');
    Route::get('/notifikasi', [BrideGroomController::class, 'notifications'])->name('notifications');
});

/*
|--------------------------------------------------------------------------
| Verifikator Portal
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:verifikator'])->prefix('verifikator')->name('verifikator.')->group(function () {
    Route::get('/dashboard', [VerifierController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan', [VerifierController::class, 'index'])->name('applications');
    Route::get('/pengajuan/{id}', [VerifierController::class, 'show'])->name('applications.show');
    Route::post('/pengajuan/{id}/verify', [VerifierController::class, 'verifyDocument'])->name('applications.verify');
    Route::get('/riwayat', [VerifierController::class, 'history'])->name('history');
});

/*
|--------------------------------------------------------------------------
| Penghulu Portal
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:penghulu'])->prefix('penghulu')->name('penghulu.')->group(function () {
    Route::get('/dashboard', [OfficiantController::class, 'dashboard'])->name('dashboard');
    Route::get('/jadwal', [OfficiantController::class, 'schedules'])->name('schedules');
    Route::get('/jadwal/{id}', [OfficiantController::class, 'scheduleDetail'])->name('schedules.show');
    Route::post('/jadwal/{id}/konfirmasi', [OfficiantController::class, 'confirmAssignment'])->name('schedules.confirm');
    Route::post('/jadwal/{id}/pelaksanaan', [OfficiantController::class, 'updateExecutionStatus'])->name('schedules.execution');
    Route::get('/laporan-kinerja', [OfficiantController::class, 'reports'])->name('reports');
    Route::get('/profil', [OfficiantController::class, 'profile'])->name('profile');
    Route::post('/profil', [OfficiantController::class, 'updateProfile'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Admin KUA Portal
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengantin', [AdminController::class, 'couples'])->name('couples');
    Route::get('/jadwal', [AdminController::class, 'schedules'])->name('schedules');
    Route::post('/jadwal/store', [AdminController::class, 'storeSchedule'])->name('schedules.store');
    Route::post('/jadwal/{id}/update', [AdminController::class, 'updateSchedule'])->name('schedules.update');
    Route::get('/petugas', [AdminController::class, 'officials'])->name('officials');
    Route::post('/petugas/penghulu/{id}/toggle', [AdminController::class, 'toggleOfficiantAvailability'])->name('officials.officiant.toggle');
    Route::get('/nikah-massal', [AdminController::class, 'massWeddings'])->name('mass_weddings');
    Route::post('/nikah-massal/store', [AdminController::class, 'storeMassWedding'])->name('mass_weddings.store');
    Route::get('/nikah-massal/{id}/peserta', [AdminController::class, 'massWeddingParticipants'])->name('mass_weddings.participants');
    Route::post('/nikah-massal/peserta/{id}/status', [AdminController::class, 'updateMassRegistrationStatus'])->name('mass_weddings.participant.status');
    Route::get('/banners', [AdminController::class, 'banners'])->name('banners');
    Route::post('/banners/store', [AdminController::class, 'storeBanner'])->name('banners.store');
    Route::get('/panduan', [AdminController::class, 'guides'])->name('guides');
    Route::post('/panduan/store', [AdminController::class, 'storeGuide'])->name('guides.store');
    Route::get('/laporan', [AdminController::class, 'reports'])->name('reports');
    Route::post('/broadcast', [AdminController::class, 'sendBroadcast'])->name('broadcast');
});

/*
|--------------------------------------------------------------------------
| Super Admin Portal
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengguna', [SuperAdminController::class, 'users'])->name('users');
    Route::post('/pengguna/store', [SuperAdminController::class, 'storeUser'])->name('users.store');
    Route::post('/pengguna/{id}/toggle', [SuperAdminController::class, 'toggleUserStatus'])->name('users.toggle');
    Route::post('/pengguna/{id}/reset-password', [SuperAdminController::class, 'resetUserPassword'])->name('users.reset_password');
    Route::get('/roles', [SuperAdminController::class, 'roles'])->name('roles');
    Route::get('/tema-undangan', [SuperAdminController::class, 'themes'])->name('themes');
    Route::post('/tema-undangan/{id}/toggle', [SuperAdminController::class, 'toggleThemeStatus'])->name('themes.toggle');
    Route::get('/pengaturan', [SuperAdminController::class, 'settings'])->name('settings');
    Route::get('/pengaturan/reset', [SuperAdminController::class, 'showResetForm'])->name('settings.reset');
    Route::post('/pengaturan/reset', [SuperAdminController::class, 'executeReset'])->name('settings.reset.execute');
    Route::get('/log-aktivitas', [SuperAdminController::class, 'logs'])->name('logs');
});
