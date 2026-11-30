<?php

use App\Http\Controllers\ExportController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('kunjungan.index');
});

Route::get('/kunjungan/export/pdf', [ExportController::class, 'pdf'])->name('kunjungan.pdf');
Route::get('/kunjungan/export/excel', [ExportController::class, 'excel'])->name('kunjungan.excel');

Route::resource('siswa', SiswaController::class);
Route::resource('obat', ObatController::class);
Route::resource('kunjungan', KunjunganController::class);