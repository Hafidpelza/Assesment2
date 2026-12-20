<?php

use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\AsupanMakananController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/kegiatan');
Route::resource('kegiatan', KegiatanController::class);

// Rute CRUD Exercise (Bagian Qidam)
Route::resource('exercise', ExerciseController::class)->only(['index', 'store', 'update', 'destroy']);

// RUTE CRUD ASUPAN MAKANAN (BAGIAN TIARA)
Route::prefix('asupan-makanan')->name('asupan-makanan.')->controller(AsupanMakananController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::delete('/bulk-delete', 'bulkDestroy')->name('bulk-destroy');

    Route::get('/rekap-harian', 'dailySummary')->name('summary');
    Route::post('/rekap-harian', 'storeTarget')->name('target.store');
    Route::delete('/rekap-harian/target', 'destroyTarget')->name('target.destroy');

    Route::get('/{asupanMakanan}', 'show')->name('show');
    Route::get('/{asupanMakanan}/edit', 'edit')->name('edit');
    Route::match(['put', 'post'], '/{asupanMakanan}', 'update')->name('update');
    Route::delete('/{asupanMakanan}', 'destroy')->name('destroy');
});