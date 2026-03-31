<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;

// Halaman Awal
Route::get('/', function () { return redirect('/login'); });

// Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/aspirasi/update/{id}', [AdminController::class, 'update'])->name('admin.aspirasi.update');
    Route::delete('/admin/aspirasi/delete/{id}', [AdminController::class, 'destroy'])->name('admin.aspirasi.delete');
});

Route::middleware('auth:siswa')->group(function () {
    Route::get('/siswa/dashboard', [SiswaController::class, 'index'])->name('siswa.dashboard');

    // PERHATIKAN BARIS INI: Pastikan namanya sama persis
    Route::post('/siswa/aspirasi', [SiswaController::class, 'store'])->name('siswa.aspirasi.store');
});
