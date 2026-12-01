<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('kunjungan.index');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/kunjungan/export/pdf', [ExportController::class, 'pdf'])->name('kunjungan.pdf');
    Route::get('/kunjungan/export/excel', [ExportController::class, 'excel'])->name('kunjungan.excel');

    Route::resource('siswa', SiswaController::class);
    Route::resource('obat', ObatController::class);
    Route::resource('kunjungan', KunjunganController::class);
});
