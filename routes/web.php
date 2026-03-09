<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AspirasiController;

Route::get('/', function () {
    return view('guest.login');
})->middleware('tamu')->name('login');

Route::post('loginSiswa',[SiswaController::class, 'login'])->name('siswa.login');
Route::post('loginAdmin',[AdminController::class, 'login'])->name('admin.login');

Route::prefix('siswa')->middleware('auth:siswa')->group(function() {
    Route::get('/dashboard', [SiswaController::class, 'index'])->name('siswa.dashboard');
    Route::post('/kirim-aspirasi', [AspirasiController::class, 'tambahInput'])->name('siswa.tambah-aspirasi');

    Route::post('/logout', [SiswaController::class, 'logout'])->name('siswa.logout');
});

Route::prefix('admin')->middleware('auth:admin')->group(function() {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/kirim-balasan', [AspirasiController::class, 'tambahAspirasi'])->name('tambahAspirasi');

    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
});