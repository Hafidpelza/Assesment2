<?php

use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\AsupanMakananController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/kegiatan');

// Endpoint 1: /kegiatan (GET, POST, DELETE)
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
Route::delete('/kegiatan', [KegiatanController::class, 'destroyAll'])->name('kegiatan.destroyAll');

// Endpoint 2: /kegiatan/tanggal/{tanggal} (GET, POST, DELETE)
// Harus ditulis SEBELUM /kegiatan/{id} supaya "tanggal" tidak dianggap sebagai id.
Route::get('/kegiatan/tanggal/{tanggal}', [KegiatanController::class, 'byTanggal'])->name('kegiatan.tanggal');
Route::post('/kegiatan/tanggal/{tanggal}', [KegiatanController::class, 'storeByTanggal'])->name('kegiatan.storeTanggal');
Route::delete('/kegiatan/tanggal/{tanggal}', [KegiatanController::class, 'destroyByTanggal'])->name('kegiatan.destroyByTanggal');

// Endpoint 3: /kegiatan/{id} (GET, POST, DELETE)
Route::get('/kegiatan/{id}', [KegiatanController::class, 'show'])->name('kegiatan.show');
Route::post('/kegiatan/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');
Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');

// Endpoint 1: /exercise (GET, POST, DELETE)
Route::get('/exercise', [ExerciseController::class, 'index'])->name('exercise.index');
Route::post('/exercise', [ExerciseController::class, 'store'])->name('exercise.store');
Route::delete('/exercise', [ExerciseController::class, 'destroyAll'])->name('exercise.destroyAll');

// Endpoint 2: /exercise/kategori/{kategori} (GET, POST, DELETE)
Route::get('/exercise/kategori/{kategori}', [ExerciseController::class, 'byKategori'])->name('exercise.kategori');
Route::post('/exercise/kategori/{kategori}', [ExerciseController::class, 'storeByKategori'])->name('exercise.storeKategori');
Route::delete('/exercise/kategori/{kategori}', [ExerciseController::class, 'destroyByKategori'])->name('exercise.destroyByKategori');

// Endpoint 3: /exercise/{id} (GET, POST, DELETE)
Route::get('/exercise/{id}', [ExerciseController::class, 'show'])->name('exercise.show');
Route::post('/exercise/{id}', [ExerciseController::class, 'update'])->name('exercise.update');
Route::delete('/exercise/{id}', [ExerciseController::class, 'destroy'])->name('exercise.destroy');

// Rute Asupan Makanan (Bagian Tiara - Minimal 3 Endpoint Lengkap)
Route::resource('asupan-makanan', AsupanMakananController::class)
    ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);