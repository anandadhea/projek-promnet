<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\DosenPaController;
use App\Http\Controllers\CatatanBimbinganController;
use App\Http\Controllers\MahasiswaCatatanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProdiController;

Route::get('/login', [AuthController::class, 'showlogin'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

Route::middleware(['auth', 'role:mahasiswa'])->group(function() {

    Route::get('/mahasiswa/dashboard', function() {
        return view('mahasiswa.mahasiswa');
    })->name('mahasiswa.dashboard');

    // Profil mahasiswa
    Route::get('/mahasiswa/profil', function() {
        return view('mahasiswa.profil-mahasiswa');
    })->name('mahasiswa.profil');

    // Fitur aktivitas mahasiswa
    Route::get('/mahasiswa/aktivitas', [AktivitasController::class, 'index'])
        ->name('mahasiswa.aktivitas.index');

    Route::get('/mahasiswa/aktivitas/tambah', [AktivitasController::class, 'create'])
        ->name('mahasiswa.aktivitas.create');

    Route::post('/mahasiswa/aktivitas', [AktivitasController::class, 'store'])
        ->name('mahasiswa.aktivitas.store');

    Route::get('/mahasiswa/aktivitas/{id}', [AktivitasController::class, 'show'])
        ->name('mahasiswa.aktivitas.show');

    Route::get('/mahasiswa/aktivitas/{id}/edit', [AktivitasController::class, 'edit'])
        ->name('mahasiswa.aktivitas.edit');

    Route::put('/mahasiswa/aktivitas/{id}', [AktivitasController::class, 'update'])
        ->name('mahasiswa.aktivitas.update');

    Route::delete('/mahasiswa/aktivitas/{id}', [AktivitasController::class, 'destroy'])
        ->name('mahasiswa.aktivitas.destroy');

    
    Route::get('/mahasiswa/prestasi', [PrestasiController::class, 'index'])
        ->name('mahasiswa.prestasi.index');

    Route::get('/mahasiswa/prestasi/tambah', [PrestasiController::class, 'create'])
        ->name('mahasiswa.prestasi.create');

    Route::post('/mahasiswa/prestasi', [PrestasiController::class, 'store'])
        ->name('mahasiswa.prestasi.store');

    Route::get('/mahasiswa/prestasi/{id}', [PrestasiController::class, 'show'])
        ->name('mahasiswa.prestasi.show');

    Route::get('/mahasiswa/prestasi/{id}/edit', [PrestasiController::class, 'edit'])
        ->name('mahasiswa.prestasi.edit');

    Route::put('/mahasiswa/prestasi/{id}', [PrestasiController::class, 'update'])
        ->name('mahasiswa.prestasi.update');

    Route::delete('/mahasiswa/prestasi/{id}', [PrestasiController::class, 'destroy'])
        ->name('mahasiswa.prestasi.destroy');

    Route::get('/mahasiswa/portofolio', [PortofolioController::class, 'index'])
        ->name('mahasiswa.portofolio.index');

    Route::get('/mahasiswa/catatan-bimbingan', [MahasiswaCatatanController::class, 'index'])
        ->name('mahasiswa.catatan.index');

});

// Dashboard dosen PA
Route::middleware(['auth', 'role:dosen-pa'])->group(function() {
    Route::get('/dosen-pa/dashboard', [DosenPaController::class, 'index'])
        ->name('dosen-pa.dashboard');

    //verfikasi aktivitas mahasiswa
    Route::patch('/dosen-pa/aktivitas/{id}/verifikasi', [DosenPaController::class, 'verifikasi'])
        ->name('dosen-pa.aktivitas.verifikasi');

    Route::get('/dosen-pa/catatan', [CatatanBimbinganController::class, 'index'])
        ->name('dosen-pa.catatan.index');

    Route::get('/dosen-pa/catatan/tambah', [CatatanBimbinganController::class, 'create'])
        ->name('dosen-pa.catatan.create');

    Route::post('/dosen-pa/catatan', [CatatanBimbinganController::class, 'store'])
        ->name('dosen-pa.catatan.store');

    Route::get('/dosen-pa/catatan/{id}/edit', [CatatanBimbinganController::class, 'edit'])
        ->name('dosen-pa.catatan.edit');

    Route::put('/dosen-pa/catatan/{id}', [CatatanBimbinganController::class, 'update'])
        ->name('dosen-pa.catatan.update');

    Route::delete('/dosen-pa/catatan/{id}', [CatatanBimbinganController::class, 'destroy'])
        ->name('dosen-pa.catatan.destroy');

    //daftar mahasiswa bimbingan
    Route::get('/dosen-pa/mahasiswa', [DosenPaController::class, 'mahasiswa'])
        ->name('dosen-pa.mahasiswa.index');

    //monitoring aktivitas mahasiswa
    Route::get('/dosen-pa/monitoring', [DosenPaController::class, 'monitoring'])
        ->name('dosen-pa.monitoring.index');

    //detail aktiivtas mahasiswa
    Route::get('/dosen-pa/monitoring/{id}', [DosenPaController::class, 'detailAktivitas'])
        ->name('dosen-pa.monitoring.detail');

    Route::get('/dosen-pa/verifikasi', [DosenPaController::class, 'halamanVerifikasi'])
        ->name('dosen-pa.verifikasi.index');

    Route::patch('/dosen-pa/aktivitas/{id}/tolak', [DosenPaController::class, 'tolakAktivitas'])
        ->name('dosen-pa.aktivitas.tolak');

    //monitoring prestasi 
    Route::get('/dosen-pa/prestasi', [DosenPaController::class, 'monitoringPrestasi'])
        ->name('dosen-pa.prestasi.index');

    Route::get('/dosen-pa/prestasi/{id}', [DosenPaController::class, 'detailPrestasi'])
        ->name('dosen-pa.prestasi.detail');

    //verifikasi dan penolakan prestasi
    Route::patch('/dosen-pa/prestasi/{id}/verifikasi', [DosenPaController::class, 'verifikasiPrestasi'])
        ->name('dosen-pa.prestasi.verifikasi');

    Route::patch('/dosen-pa/prestasi/{id}/tolak', [DosenPaController::class, 'tolakPrestasi'])
        ->name('dosen-pa.prestasi.tolak');
});

// Dashboard admin
Route::middleware(['auth', 'role:admin'])->group(function() {
    Route::get('/admin/dashboard', function() {
        $totalMahasiswa = \App\Models\User::where('role', 'mahasiswa')->count();

        $totalDosen = \App\Models\User::where('role', 'dosen-pa')->count();

        $totalPengguna = \App\Models\User::count();

        $mahasiswaTerdaftar = \App\Models\User::where('role', 'mahasiswa')
            ->whereNotNull('dosen_pa_id')
            ->count();
        
            return view('admin.index', compact(
                'totalMahasiswa',
                'totalDosen',
                'totalPengguna',
                'mahasiswaTerdaftar'
            ));

    })->name('admin.dashboard');

    //kelola data mahasiswa
    Route::get('/admin/mahasiswa', [AdminController::class, 'mahasiswa'])
        ->name('admin.mahasiswa.index');

    //form tambah mahasiswa
    Route::get('/admin/mahasiswa/tambah', [AdminController::class, 'formTambahMahasiswa'])
        ->name('admin.mahasiswa.create');

    //simpan data mahasiswa
    Route::post('/admin/mahasiswa', [AdminController::class, 'simpanMahasiswa'])
        ->name('admin.mahasiswa.store');

    //kelola data mahasiswa
    Route::get('/admin/mahasiswa', [AdminController::class, 'mahasiswa'])
        ->name('admin.mahasiswa.index');

    Route::get('/admin/mahasiswa/tambah', [AdminController::class, 'formTambahMahasiswa'])
        ->name('admin.mahasiswa.create');

    Route::post('/admin/mahasiswa', [AdminController::class, 'simpanMahasiswa'])
        ->name('admin.mahasiswa.store');

    //edit data mahasiswa
    Route::get('/admin/mahasiswa/{id}/edit', [AdminController::class, 'formEditMahasiswa'])
        ->name('admin.mahasiswa.edit');

    //update data mahasiswa
    Route::put('/admin/mahasiswa/{id}', [AdminController::class, 'updateMahasiswa'])
        ->name('admin.mahasiswa.update');

    //hapus data mahasiswa
    Route::delete('/admin/mahasiswa/{id}', [AdminController::class, 'hapusMahasiswa'])
        ->name('admin.mahasiswa.destroy');

    //kelola data dosen
    Route::get('/admin/dosen', [AdminController::class, 'dosen'])
        ->name('admin.dosen.index');

    Route::get('/admin/dosen/tambah', [AdminController::class, 'formTambahDosen'])
        ->name('admin.dosen.create');

    Route::post('/admin/dosen', [AdminController::class, 'simpanDosen'])
        ->name('admin.dosen.store');

    Route::get('/admin/dosen/{id}/edit', [AdminController::class, 'formEditDosen'])
        ->name('admin.dosen.edit');

    Route::put('/admin/dosen/{id}', [AdminController::class, 'updateDosen'])
        ->name('admin.dosen.update');

    Route::delete('/admin/dosen/{id}', [AdminController::class, 'hapusDosen'])
        ->name('admin.dosen.destroy');

    //kelola akun pengguna
    Route::get('/admin/akun', [AdminController::class, 'akunPengguna'])
        ->name('admin.akun.index');

    Route::put('/admin/akun/{id}/status', [AdminController::class, 'updateStatusAkun'])
        ->name('admin.akun.status');

    // Kelola Kelompok Mabim
    Route::get('/admin/kelompok', [AdminController::class, 'kelompokMabim'])
        ->name('admin.kelompok.index');

    Route::get('/admin/kelompok/tambah', [AdminController::class, 'formTambahKelompok'])
        ->name('admin.kelompok.create');

    Route::post('/admin/kelompok', [AdminController::class, 'simpanKelompok'])
        ->name('admin.kelompok.store');

    Route::get('/admin/kelompok/{id}/edit', [AdminController::class, 'formEditKelompok'])
        ->name('admin.kelompok.edit');

    Route::put('/admin/kelompok/{id}', [AdminController::class, 'updateKelompok'])
        ->name('admin.kelompok.update');

    Route::delete('/admin/kelompok/{id}', [AdminController::class, 'hapusKelompok'])
        ->name('admin.kelompok.destroy');
});

// Dashboard prodi
Route::middleware(['auth', 'role:prodi'])->group(function (){
    Route::get('/prodi/dashboard', [ProdiController::class, 'index'])
    ->name('prodi.dashboard');

    //rekap aktivitas mahasiswa
    Route::get('/prodi/rekap-aktivitas', [ProdiController::class, 'rekapAktivitas'])
        ->name('prodi.rekap-aktivitas');

    Route::get('/prodi/monitoring-keterlibatan', [ProdiController::class, 'monitoringKeterlibatan'])
        ->name('prodi.monitoring-keterlibatan');
});


