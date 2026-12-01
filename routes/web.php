<?php

use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/dashboard', [\App\Http\Controllers\Dashboard::class, 'index'])->name('dashboard');

Route::resource('siswa', SiswaController::class)->except('show');
Route::resource('obat', ObatController::class)->except('show');
Route::resource('kunjungan', KunjunganController::class)->except('show');
