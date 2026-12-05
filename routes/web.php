<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showlogin'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');

//dashboard mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function() {
    Route::get('/mahasiswa/dashboard', function() {
        return view('auth.mahasiswa');
    });
});

//dashboard dosen pa
Route::middleware(['auth', 'role:dosen-pa'])->group(function() {
    Route::get('/dosen-pa/dashboard', function() {
        return view('auth.dosen-pa');
    });
});

//dashboard admin
Route::middleware(['auth', 'role:admin'])->group (function() {
    Route::get('/admin/dashboard', function() {
        return view('auth.admin');
    });
});

//dashboard prodi
Route::middleware(['auth', 'role:prodi'])->group(function() {
    Route::get('/prodi/dashboard', function() {
        return view('auth.prodi');
    });
});

