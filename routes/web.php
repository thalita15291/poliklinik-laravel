<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;
use App\Http\Controllers\Pasien\PoliController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Ganti Password (Semua Role: Admin, Dokter, Pasien)
Route::middleware(['auth'])->group(function () {
    Route::get('/ganti-password', [AuthController::class, 'showChangePassword'])->name('password.edit');
    Route::post('/ganti-password', [AuthController::class, 'updatePassword'])->name('password.update');
});

// Route Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Export Excel & PDF (Wajib ditaruh di atas Route::resource)
    Route::get('/dokter/export/excel', [DokterController::class, 'exportExcel'])->name('dokter.excel');
    Route::get('/dokter/export/pdf', [DokterController::class, 'exportPdf'])->name('dokter.pdf');

    Route::get('/pasien/export/excel', [PasienController::class, 'exportExcel'])->name('pasien.excel');
    Route::get('/pasien/export/pdf', [PasienController::class, 'exportPdf'])->name('pasien.pdf');

    Route::get('/obat/export/excel', [ObatController::class, 'exportExcel'])->name('obat.excel');
    Route::get('/obat/export/pdf', [ObatController::class, 'exportPdf'])->name('obat.pdf');

    Route::resource('polis', AdminPoliController::class);
    Route::resource('dokter', DokterController::class);
    Route::resource('pasien', PasienController::class);
    Route::resource('obat', ObatController::class);
});

// Route Dokter
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');

    Route::resource('jadwal-periksa', JadwalPeriksaController::class);

    // Route Periksa Pasien
    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])
        ->name('periksa-pasien.index');

    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])
        ->name('periksa-pasien.store');

    Route::get('/periksa-pasien/{id}', [PeriksaPasienController::class, 'create'])
        ->name('periksa-pasien.create');

    // Route Riwayat Pasien
    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])
        ->name('riwayat-pasien.index');

    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])
        ->name('riwayat-pasien.show');
});

// Route Pasien
Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/dashboard', function () {
        return view('pasien.dashboard');
    })->name('pasien.dashboard');

    Route::get('/daftar', [PoliController::class, 'get'])->name('pasien.daftar');
    Route::post('/daftar', [PoliController::class, 'submit'])->name('pasien.daftar.submit');

    // Route Riwayat Pendaftaran Poli Pasien
    Route::get('/riwayat', [PoliController::class, 'riwayat'])->name('pasien.riwayat');

    Route::get('/riwayat/{id}', [PoliController::class, 'detail'])
        ->whereNumber('id')
        ->name('pasien.riwayat.detail');
});