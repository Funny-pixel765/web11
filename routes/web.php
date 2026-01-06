<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::get('/tambah', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
Route::post('/simpan', [MahasiswaController::class, 'store'])->name('mahasiswa.store');