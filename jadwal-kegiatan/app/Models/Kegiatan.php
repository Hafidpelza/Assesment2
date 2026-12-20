<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    // Nama tabel yang dipakai model ini
    protected $table = 'kegiatans';

    // Kolom yang BOLEH diisi lewat create() / update().
    // Kalau kolom tidak ada di sini, datanya diabaikan / error MassAssignment.
    protected $fillable = [
        'nama_kegiatan',
        'tanggal_kegiatan',
        'waktu_mulai',
        'waktu_selesai',
        'total_menit',
    ];

    // Mengubah tipe data otomatis saat diambil dari database.
    // 'date' -> kolom jadi objek Carbon, sehingga bisa ->format('d/m/Y')
    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];

    /**
     * ACCESSOR: total_waktu
     * Fungsi: membuat "kolom virtual" berformat "3 jam/30 menit" (dipakai di tabel).
     * Cara panggil di view: $kegiatan->total_waktu
     */
    public function getTotalWaktuAttribute(): string
    {
        return self::formatMenit($this->total_menit, '/');
    }

    /**
     * ACCESSOR: rentang_waktu
     * Fungsi: menggabungkan jam mulai & selesai jadi "06:30-10:00".
     * substr(..., 0, 5) memotong "06:30:00" menjadi "06:30" (membuang detik).
     * Cara panggil di view: $kegiatan->rentang_waktu
     */
    public function getRentangWaktuAttribute(): string
    {
        return substr($this->waktu_mulai, 0, 5) . '-' . substr($this->waktu_selesai, 0, 5);
    }

    /**
     * Fungsi: mengubah jumlah menit menjadi teks "X jam Y menit".
     * Contoh: 210 menit -> "3 jam 30 menit".
     * static = dipanggil tanpa membuat objek: Kegiatan::formatMenit(210)
     */
    public static function formatMenit(int $menit, string $pemisah = ' '): string
    {
        $jam = intdiv($menit, 60);   // pembagian bulat: jumlah jam
        $sisa = $menit % 60;         // sisa pembagian: menit yang tersisa

        return "{$jam} jam{$pemisah}{$sisa} menit";
    }
}