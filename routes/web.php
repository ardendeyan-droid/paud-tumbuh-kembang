<?php

use App\Http\Controllers\AnalitikController;
use App\Http\Controllers\AspekIndikatorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PenilaianHarianController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// 1. ROUTE PUBLIK & DASHBOARD
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('murid', [MuridController::class, 'index'])->name('murid.index');
Route::get('murid/{id}', [MuridController::class, 'show'])->name('murid.show');

// 2. ROUTE GUEST (Form Login & Autentikasi)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
});

// 3. ROUTE HARUS LOGIN (Auth User)
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Rapor (cetak & unduh PDF) khusus user login
    Route::get('murid/{id}/rapor', [MuridController::class, 'rapor'])->name('murid.rapor');
    Route::get('murid/{id}/rapor/pdf', [MuridController::class, 'raporPdf'])->name('murid.rapor.pdf');

    // KHUSUS ROLE ADMIN (Pengaturan Sekolah, Manajemen User, Master Aspek/Indikator, & CRUD Murid)
    Route::middleware('role:admin')->group(function () {
        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil.update');
        Route::resource('users', UserController::class)->except(['show']);

        // Master Aspek & Indikator
        Route::get('aspek-indikator', [AspekIndikatorController::class, 'index'])->name('aspek.index');
        Route::post('aspek', [AspekIndikatorController::class, 'storeAspek'])->name('aspek.store');
        Route::put('aspek/{id}', [AspekIndikatorController::class, 'updateAspek'])->name('aspek.update');
        Route::delete('aspek/{id}', [AspekIndikatorController::class, 'destroyAspek'])->name('aspek.destroy');

        Route::post('indikator', [AspekIndikatorController::class, 'storeIndikator'])->name('indikator.store');
        Route::put('indikator/{id}', [AspekIndikatorController::class, 'updateIndikator'])->name('indikator.update');
        Route::delete('indikator/{id}', [AspekIndikatorController::class, 'destroyIndikator'])->name('indikator.destroy');

        // CRUD Murid
        Route::get('murid/create/form', [MuridController::class, 'create'])->name('murid.create');
        Route::post('murid/store', [MuridController::class, 'store'])->name('murid.store');
        Route::get('murid/{id}/edit', [MuridController::class, 'edit'])->name('murid.edit');
        Route::put('murid/{id}', [MuridController::class, 'update'])->name('murid.update');
        Route::delete('murid/{id}', [MuridController::class, 'destroy'])->name('murid.destroy');
    });

    // KHUSUS ROLE ADMIN & GURU (Penilaian Harian, Massal, Rekapitulasi, & Analitik)
    Route::middleware('role:admin,guru')->group(function () {
        Route::get('penilaian', [PenilaianHarianController::class, 'index'])->name('penilaian.index');
        Route::get('penilaian/create', [PenilaianHarianController::class, 'create'])->name('penilaian.create');
        Route::get('penilaian/massal', [PenilaianHarianController::class, 'createMassal'])->name('penilaian.massal');
        Route::post('penilaian/massal', [PenilaianHarianController::class, 'storeMassal'])->name('penilaian.massal.store');
        Route::post('penilaian', [PenilaianHarianController::class, 'store'])->name('penilaian.store');
        Route::get('penilaian/{id}/edit', [PenilaianHarianController::class, 'edit'])->name('penilaian.edit');
        Route::put('penilaian/{id}', [PenilaianHarianController::class, 'update'])->name('penilaian.update');
        Route::delete('penilaian/{id}', [PenilaianHarianController::class, 'destroy'])->name('penilaian.destroy');

        // Rekapitulasi & Export CSV/Excel
        Route::get('rekap', [RekapController::class, 'index'])->name('rekap.index');
        Route::get('rekap/export', [RekapController::class, 'exportCsv'])->name('rekap.export');

        // Analitik Perkembangan
        Route::get('analitik', [AnalitikController::class, 'index'])->name('analitik.index');
    });
});
