<?php

use App\Http\Controllers\Admin\AdminKegiatanController;
use App\Http\Controllers\Admin\AdminTugasController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\KejadianDaruratController as AdminKejadianDaruratController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Petugas\GaleriController as PetugasGaleriController;use App\Http\Controllers\Petugas\PetugasLaporanController;
use App\Http\Controllers\Petugas\PetugasTugasController;
use App\Http\Controllers\Pimpinan\GaleriController as PimpinanGaleriController;
use App\Http\Controllers\Pimpinan\KejadianDaruratController as PimpinanKejadianDaruratController;

use App\Http\Controllers\Pimpinan\PimpinanKegiatanController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// ============================================================
// ROUTE GUEST (LOGIN)
// ============================================================
Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ============================================================
// ROUTE NOTIFIKASI UNREAD (SEMUA ROLE)
// ============================================================
Route::get('/notifikasi/unread', [NotifikasiController::class, 'unread'])
    ->middleware('auth')
    ->name('notifikasi.unread');

// ============================================================
// ROUTE ADMIN
// ============================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminKegiatanController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/semua-kegiatan', [AdminKegiatanController::class, 'semuaKegiatan'])
            ->name('kegiatan.index');
Route::get('/kegiatan/create', [AdminKegiatanController::class, 'create'])
    ->name('kegiatan.create');
Route::post('/kegiatan', [AdminKegiatanController::class, 'store'])
    ->name('kegiatan.store');

Route::get('/kegiatan/{id}/edit', [AdminKegiatanController::class, 'edit'])
    ->whereNumber('id')
    ->name('kegiatan.edit');
Route::put('/kegiatan/{id}', [AdminKegiatanController::class, 'update'])
    ->whereNumber('id')
    ->name('kegiatan.update');



        Route::get('/kegiatan/detail/{id}', [AdminKegiatanController::class, 'detailKegiatan'])
            ->whereNumber('id')
            ->name('kegiatan.detail');
        Route::patch('/kegiatan/{id}/selesaikan', [AdminKegiatanController::class, 'selesaikan'])
            ->whereNumber('id')
            ->name('kegiatan.selesaikan');

        Route::get('/tugas/bagikan/{kegiatanId}', [AdminTugasController::class, 'bagikan'])
            ->whereNumber('kegiatanId')
            ->name('tugas.bagikan');
        Route::post('/tugas/bagikan/{kegiatanId}', [AdminTugasController::class, 'simpan'])
            ->whereNumber('kegiatanId')
            ->name('tugas.simpan');

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');
        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])
            ->whereNumber('id')
            ->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])
            ->whereNumber('id')
            ->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])
            ->whereNumber('id')
            ->name('users.destroy');
        Route::patch('/users/{id}/reset-password', [UserController::class, 'resetPassword'])
            ->whereNumber('id')
            ->name('users.reset-password');

Route::get('/laporan/bulanan', [LaporanController::class, 'laporanBulanan'])
    ->name('laporan.bulanan');
Route::get('/laporan/bulanan/pdf', [LaporanController::class, 'exportBulananPdf'])
    ->name('laporan.bulanan.pdf');
Route::get('/laporan/tahunan', [LaporanController::class, 'laporanTahunan'])
    ->name('laporan.tahunan');
Route::get('/laporan/tahunan/pdf', [LaporanController::class, 'exportTahunanPdf'])
    ->name('laporan.tahunan.pdf');
Route::get('/laporan/per-petugas', [LaporanController::class, 'laporanPerPetugas'])
    ->name('laporan.per-petugas');
Route::get('/laporan/per-petugas/pdf', [LaporanController::class, 'exportPerPetugasPdf'])
    ->name('laporan.per-petugas.pdf');

// Galeri Admin
Route::get('/galeri', [AdminGaleriController::class, 'index'])
    ->name('galeri.index');
Route::patch('/galeri/{id}/featured', [AdminGaleriController::class, 'jadikanUtama'])
    ->whereNumber('id')
    ->name('galeri.featured');
Route::delete('/galeri/{id}', [AdminGaleriController::class, 'destroy'])
    ->whereNumber('id')
    ->name('galeri.destroy');

        Route::get('/kejadian-darurat', [AdminKejadianDaruratController::class, 'index'])
            ->name('kejadian-darurat.index');
        Route::get('/kejadian-darurat/{id}', [AdminKejadianDaruratController::class, 'show'])
            ->whereNumber('id')
            ->name('kejadian-darurat.show');
        Route::patch('/kejadian-darurat/{id}/proses', [AdminKejadianDaruratController::class, 'proses'])
            ->whereNumber('id')
            ->name('kejadian-darurat.proses');
        Route::patch('/kejadian-darurat/{id}/selesai', [AdminKejadianDaruratController::class, 'selesai'])
            ->whereNumber('id')
            ->name('kejadian-darurat.selesai');

        Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
            Route::get('/', [NotifikasiController::class, 'index'])->name('index');
            Route::patch('/{id}/dibaca', [NotifikasiController::class, 'tandaiDibaca'])
                ->whereNumber('id')
                ->name('dibaca');
            Route::patch('/tandai-semua-dibaca', [NotifikasiController::class, 'tandaiSemuaDibaca'])
                ->name('dibaca-semua');
            Route::delete('/hapus-semua', [NotifikasiController::class, 'hapusSemua'])
                ->name('hapus-semua');
            Route::delete('/{id}', [NotifikasiController::class, 'destroy'])
                ->whereNumber('id')
                ->name('destroy');
        });

        Route::prefix('profil')->name('profil.')->group(function () {
            Route::get('/', [ProfilController::class, 'edit'])->name('edit');
            Route::put('/', [ProfilController::class, 'update'])->name('update');
            Route::put('/password', [ProfilController::class, 'updatePassword'])
                ->name('password');
        });

        

        
    });

// ============================================================
// ROUTE PIMPINAN
// ============================================================
Route::middleware(['auth', 'role:pimpinan'])
    ->prefix('pimpinan')
    ->name('pimpinan.')
    ->group(function () {
        Route::get('/dashboard', [PimpinanKegiatanController::class, 'dashboard'])
            ->name('dashboard');
        Route::get('/izin-kegiatan', [PimpinanKegiatanController::class, 'izinKegiatan'])
            ->name('izin-kegiatan');
        Route::post('/kegiatan/approve/{id}', [PimpinanKegiatanController::class, 'approve'])
            ->whereNumber('id')
            ->name('kegiatan.approve');
        Route::post('/kegiatan/reject/{id}', [PimpinanKegiatanController::class, 'reject'])
            ->whereNumber('id')
            ->name('kegiatan.reject');
        Route::get('/monitoring', [PimpinanKegiatanController::class, 'monitoring'])
            ->name('monitoring');
        Route::get('/kegiatan/detail/{id}', [PimpinanKegiatanController::class, 'detailKegiatan'])
            ->whereNumber('id')
            ->name('kegiatan.detail');

 // Laporan Pimpinan
Route::get('/laporan/bulanan', [PimpinanKegiatanController::class, 'laporanBulanan'])
    ->name('laporan.bulanan');
Route::get('/laporan/bulanan/pdf', [PimpinanKegiatanController::class, 'exportBulananPdf'])
    ->name('laporan.bulanan.pdf');
Route::get('/laporan/tahunan', [PimpinanKegiatanController::class, 'laporanTahunan'])
    ->name('laporan.tahunan');
Route::get('/laporan/tahunan/pdf', [PimpinanKegiatanController::class, 'exportTahunanPdf'])
    ->name('laporan.tahunan.pdf');
Route::get('/laporan/per-petugas', [PimpinanKegiatanController::class, 'laporanPerPetugas'])
    ->name('laporan.per-petugas');
Route::get('/laporan/per-petugas/pdf', [PimpinanKegiatanController::class, 'exportPerPetugasPdf'])
    ->name('laporan.per-petugas.pdf');

        // Galeri Pimpinan
        Route::get('/galeri', [PimpinanGaleriController::class, 'index'])
            ->name('galeri.index');

        // Kejadian Darurat Pimpinan
        Route::get('/kejadian-darurat', [PimpinanKejadianDaruratController::class, 'index'])
            ->name('kejadian-darurat.index');
        Route::get('/kejadian-darurat/{id}', [PimpinanKejadianDaruratController::class, 'show'])
            ->whereNumber('id')
            ->name('kejadian-darurat.show');


        // Notifikasi Pimpinan
        Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
            Route::get('/', [NotifikasiController::class, 'index'])->name('index');
            Route::patch('/{id}/dibaca', [NotifikasiController::class, 'tandaiDibaca'])
                ->whereNumber('id')
                ->name('dibaca');
            Route::patch('/tandai-semua-dibaca', [NotifikasiController::class, 'tandaiSemuaDibaca'])
                ->name('dibaca-semua');
            Route::delete('/hapus-semua', [NotifikasiController::class, 'hapusSemua'])
                ->name('hapus-semua');
            Route::delete('/{id}', [NotifikasiController::class, 'destroy'])
                ->whereNumber('id')
                ->name('destroy');
        });

        // Profil Pimpinan
        Route::prefix('profil')->name('profil.')->group(function () {
            Route::get('/', [ProfilController::class, 'edit'])->name('edit');
            Route::put('/', [ProfilController::class, 'update'])->name('update');
            Route::put('/password', [ProfilController::class, 'updatePassword'])
                ->name('password');
        });
    });

// ============================================================
// ROUTE PETUGAS
// ============================================================
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', [PetugasTugasController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/tugas', [PetugasTugasController::class, 'tugasIndex'])
            ->name('tugas.index');
        Route::patch('/tugas/{id}/terima', [PetugasTugasController::class, 'terima'])
            ->whereNumber('id')
            ->name('tugas.terima');
        Route::patch('/tugas/{id}/tolak', [PetugasTugasController::class, 'tolak'])
            ->whereNumber('id')
            ->name('tugas.tolak');
        Route::get('/kegiatan/detail/{id}', [PetugasTugasController::class, 'detailKegiatan'])
            ->whereNumber('id')
            ->name('kegiatan.detail');

Route::get('/laporan/create/{tugasId}', [PetugasLaporanController::class, 'create'])
    ->whereNumber('tugasId')
    ->name('laporan.create');
Route::post('/laporan/{tugasId}', [PetugasLaporanController::class, 'store'])
    ->whereNumber('tugasId')
    ->name('laporan.store');
Route::get('/laporan/edit/{id}', [PetugasLaporanController::class, 'edit'])
    ->whereNumber('id')
    ->name('laporan.edit');
Route::put('/laporan/{id}', [PetugasLaporanController::class, 'update'])
    ->whereNumber('id')
    ->name('laporan.update');

        Route::get('/laporan/riwayat', [PetugasTugasController::class, 'riwayatLaporan'])
            ->name('laporan.riwayat');
        Route::get('/laporan/riwayat/pdf', [PetugasTugasController::class, 'exportRiwayatPdf'])
            ->name('laporan.riwayat.pdf');

        // Galeri
        Route::get('/galeri', [PetugasGaleriController::class, 'index'])
    ->name('galeri.index');

        // Notifikasi Petugas
        Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
            Route::get('/', [NotifikasiController::class, 'index'])->name('index');
            Route::patch('/{id}/dibaca', [NotifikasiController::class, 'tandaiDibaca'])
                ->whereNumber('id')
                ->name('dibaca');
            Route::patch('/tandai-semua-dibaca', [NotifikasiController::class, 'tandaiSemuaDibaca'])
                ->name('dibaca-semua');
            Route::delete('/hapus-semua', [NotifikasiController::class, 'hapusSemua'])
                ->name('hapus-semua');
            Route::delete('/{id}', [NotifikasiController::class, 'destroy'])
                ->whereNumber('id')
                ->name('destroy');
        });



        // Profil Petugas
        Route::prefix('profil')->name('profil.')->group(function () {
            Route::get('/', [ProfilController::class, 'edit'])->name('edit');
            Route::put('/', [ProfilController::class, 'update'])->name('update');
            Route::put('/password', [ProfilController::class, 'updatePassword'])
                ->name('password');
        });
    });