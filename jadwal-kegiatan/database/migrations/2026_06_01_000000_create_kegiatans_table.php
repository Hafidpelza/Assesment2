<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // up(): dijalankan saat "php artisan migrate" -> MEMBUAT tabel
    public function up(): void
    {
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();                                        // kolom id (primary key, auto increment)
            $table->string('nama_kegiatan');                     // nama kegiatan (teks)
            $table->date('tanggal_kegiatan');                    // tanggal kegiatan
            $table->time('waktu_mulai');                         // jam mulai
            $table->time('waktu_selesai');                       // jam selesai
            $table->unsignedInteger('total_menit')->default(0);  // lama kegiatan dalam menit (otomatis dihitung)
            $table->timestamps();                                // kolom created_at & updated_at
        });
    }

    // down(): dijalankan saat "php artisan migrate:rollback" -> MENGHAPUS tabel
    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};