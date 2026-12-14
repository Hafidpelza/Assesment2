<?php

use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\AsupanMakananController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/kegiatan');
Route::resource('kegiatan', KegiatanController::class);

// Rute CRUD Exercise (Bagian Qidam)
Route::resource('exercise', ExerciseController::class)->only(['index', 'store', 'update', 'destroy']);

// Rute Asupan Makanan (Bagian Tiara - Minimal 3 Endpoint Lengkap)
Route::resource('asupan-makanan', AsupanMakananController::class)
    ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);