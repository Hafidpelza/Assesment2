<?php

use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\AsupanMakananController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/kegiatan');
Route::resource('kegiatan', KegiatanController::class);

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