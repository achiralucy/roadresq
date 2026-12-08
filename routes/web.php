<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Citizen;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dinas;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Supervisor;
use Illuminate\Support\Facades\Route;

// ---------- Halaman publik (tanpa login) ----------
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/laporan', [PublicController::class, 'index'])->name('public.index');
Route::get('/laporan/{report}', [PublicController::class, 'show'])->name('public.show');
Route::get('/foto/{image}', [ImageController::class, 'show'])->name('image.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->middleware('role:masyarakat,pengawas,dinas,admin')->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->middleware('role:masyarakat,pengawas,dinas,admin')->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->middleware('role:masyarakat,pengawas,dinas,admin');

    // ---------- Masyarakat ----------
    Route::middleware('role:masyarakat')->prefix('saya')->name('citizen.')->group(function () {
        Route::get('/laporan', [Citizen\ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/buat', [Citizen\ReportController::class, 'create'])->name('reports.create');
        Route::post('/laporan', [Citizen\ReportController::class, 'store'])->name('reports.store');
        Route::get('/laporan/{report}', [Citizen\ReportController::class, 'show'])->name('reports.show');
        Route::post('/laporan/{report}/batal', [Citizen\ReportController::class, 'cancel'])->name('reports.cancel');
        Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications');
        Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])->name('notifications.readAll');
        Route::get('/notifikasi/{notification}', [NotificationController::class, 'read'])->name('notifications.read');
    });

    // ---------- Pengawas Lapangan ----------
    Route::middleware('role:pengawas')->prefix('pengawas')->name('supervisor.')->group(function () {
        Route::get('/laporan', [Supervisor\ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor/{format}', [Supervisor\ReportController::class, 'export'])->name('reports.export');
        Route::get('/laporan/{report}', [Supervisor\ReportController::class, 'show'])->name('reports.show');
        Route::post('/laporan/{report}/verifikasi', [Supervisor\ReportController::class, 'verify'])->name('reports.verify');
        Route::post('/laporan/{report}/tolak', [Supervisor\ReportController::class, 'reject'])->name('reports.reject');
        Route::post('/laporan/{report}/status', [Supervisor\ReportController::class, 'updateStatus'])->name('reports.status');
        Route::post('/laporan/{report}/catatan', [Supervisor\ReportController::class, 'addNote'])->name('reports.note');
        Route::post('/laporan/{report}/urgensi', [Supervisor\ReportController::class, 'changeUrgency'])->name('reports.urgency');
        Route::post('/laporan/{report}/foto-selesai', [Supervisor\ReportController::class, 'uploadCompletion'])->name('reports.completion');
    });

    // ---------- Pegawai Dinas ----------
    Route::middleware('role:dinas')->prefix('dinas')->name('dinas.')->group(function () {
        Route::get('/laporan', [Dinas\ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor/{format}', [Dinas\ReportController::class, 'export'])->name('reports.export');
        Route::get('/laporan/{report}', [Dinas\ReportController::class, 'show'])->name('reports.show');
        Route::post('/laporan/{report}/tugaskan', [Dinas\ReportController::class, 'assign'])->name('reports.assign');
        Route::post('/penugasan/{assignment}/akhiri', [Dinas\ReportController::class, 'endAssignment'])->name('assignments.end');
    });

    // ---------- Super Admin ----------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/rekap', Admin\AggregateController::class)->name('aggregate');
        Route::post('/rekap/kirim-ulang-email', [Admin\AggregateController::class, 'retryEmails'])->name('emails.retry');
        Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('users');
        Route::post('/pengguna', [Admin\UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [Admin\UserController::class, 'update'])->name('users.update');
        Route::get('/kategori', [Admin\CategoryController::class, 'index'])->name('categories');
        Route::post('/kategori', [Admin\CategoryController::class, 'storeInfrastructure'])->name('categories.store');
        Route::put('/kategori/{category}', [Admin\CategoryController::class, 'updateInfrastructure'])->name('categories.update');
        Route::post('/kerusakan', [Admin\CategoryController::class, 'storeDamage'])->name('damages.store');
        Route::put('/kerusakan/{damage}', [Admin\CategoryController::class, 'updateDamage'])->name('damages.update');
        Route::get('/konfigurasi', [Admin\ConfigController::class, 'edit'])->name('config');
        Route::put('/konfigurasi', [Admin\ConfigController::class, 'update']);
        Route::get('/arsip', [Admin\ArchiveController::class, 'index'])->name('archive');
        Route::get('/arsip/{report}', [Admin\ArchiveController::class, 'show'])->name('archive.show');
        Route::post('/arsip/{report}/arsipkan', [Admin\ArchiveController::class, 'archive'])->name('archive.store');
        Route::post('/arsip/{report}/pulihkan', [Admin\ArchiveController::class, 'restore'])->name('archive.restore');
    });
});
