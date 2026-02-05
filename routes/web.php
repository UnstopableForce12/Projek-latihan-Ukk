<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\universal;

Route::get('/', function () {
    return view('welcome');
});

Route::post('login-siswa', [universal::class, 'login'])->name('guest.login');