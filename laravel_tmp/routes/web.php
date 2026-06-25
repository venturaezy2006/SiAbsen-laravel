<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SppController;
use App\Http\Controllers\StudentPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/staff', [AuthController::class, 'loginStaff'])->name('login.staff');
Route::post('/login/siswa', [AuthController::class, 'loginSiswa'])->name('login.siswa');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dapat diakses admin & guru
    Route::resource('mata-pelajaran', MataPelajaranController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/export', [AbsensiController::class, 'export'])->name('absensi.export');
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan/process', [ScanController::class, 'process'])->name('scan.process');
    Route::get('/api/live-absensi', [AbsensiController::class, 'live'])->name('absensi.live');

    // Khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('guru', GuruController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['guru' => 'guru']);
        Route::resource('kelas', KelasController::class)->except(['create', 'edit', 'show']);
        Route::resource('siswa', SiswaController::class)->except(['create', 'edit', 'show']);
        Route::get('/siswa/{siswa}/qrcode', [SiswaController::class, 'qrcode'])->name('siswa.qrcode');
        Route::resource('spp', SppController::class)->only(['index', 'store']);
        Route::post('/spp/{spp}/pay', [SppController::class, 'pay'])->name('spp.pay');
    });
});

Route::prefix('portal-siswa')->name('portal.')->group(function () {
    Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');
    Route::post('/spp/{spp}/pay', [StudentPortalController::class, 'pay'])->name('spp.pay');
});
