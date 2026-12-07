<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\PortofolioController;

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

});

// Dashboard dosen PA
Route::middleware(['auth', 'role:dosen-pa'])->group(function() {
    Route::get('/dosen-pa/dashboard', function() {
        return view('auth.dosen-pa');
    })->name('dosen-pa.dashboard');
});

// Dashboard admin
Route::middleware(['auth', 'role:admin'])->group(function() {
    Route::get('/admin/dashboard', function() {
        return view('auth.admin');
    })->name('admin.dashboard');
});

// Dashboard prodi
Route::middleware(['auth', 'role:prodi'])->group(function() {
    Route::get('/prodi/dashboard', function() {
        return view('auth.prodi');
    })->name('prodi.dashboard');
});


