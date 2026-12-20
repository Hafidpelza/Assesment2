<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    // === ENDPOINT 1: /kegiatan ===

    // 1. GET /kegiatan (Tampilkan semua data)
    public function index()
    {
        // Query dasar: kegiatan yang tanggalnya hari ini
        $hariIni = Kegiatan::whereDate('tanggal_kegiatan', today());

        // Jumlahkan total_menit hari ini, lalu ubah jadi teks "X jam Y menit"
        $durasiHariIni = Kegiatan::formatMenit((int) (clone $hariIni)->sum('total_menit'));

        // Jumlah kegiatan yang terjadwal hari ini
        $totalAktif = (clone $hariIni)->count();

        // Jumlah seluruh kegiatan di database
        $totalKegiatan = Kegiatan::count();

        // Data tabel: urut dari tanggal & jam terbaru, 10 data per halaman
        $kegiatans = Kegiatan::orderByDesc('tanggal_kegiatan')
            ->orderByDesc('waktu_mulai')
            ->paginate(10);

        return view('kegiatan.index', compact('durasiHariIni', 'totalAktif', 'totalKegiatan', 'kegiatans'));
    }

    // 2. POST /kegiatan (Tambah data baru)
    public function store(Request $request)
    {
        Kegiatan::create($this->validated($request));

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil disimpan.');
    }

    // 3. DELETE /kegiatan (Hapus semua data)
    public function destroyAll()
    {
        Kegiatan::query()->delete();

        return redirect()->route('kegiatan.index')
            ->with('success', 'Semua kegiatan berhasil dihapus.');
    }

    // === ENDPOINT 2: /kegiatan/tanggal/{tanggal} ===

    // 4. GET /kegiatan/tanggal/{tanggal} (Filter berdasarkan tanggal, format Y-m-d)
    public function byTanggal($tanggal)
    {
        $this->pastikanTanggalValid($tanggal);

        $kegiatans = Kegiatan::whereDate('tanggal_kegiatan', $tanggal)
            ->orderBy('waktu_mulai')
            ->get();

        $totalDurasi = Kegiatan::formatMenit((int) $kegiatans->sum('total_menit'));

        return view('kegiatan.tanggal', compact('kegiatans', 'tanggal', 'totalDurasi'));
    }

    // 5. POST /kegiatan/tanggal/{tanggal} (Tambah cepat ke tanggal tersebut)
    public function storeByTanggal(Request $request, $tanggal)
    {
        $this->pastikanTanggalValid($tanggal);

        // Tanggal diambil dari URL, bukan dari form
        $request->merge(['tanggal_kegiatan' => $tanggal]);
        Kegiatan::create($this->validated($request));

        return redirect()->route('kegiatan.tanggal', $tanggal)
            ->with('success', 'Kegiatan berhasil ditambahkan ke tanggal ' . Carbon::parse($tanggal)->format('d/m/Y') . '.');
    }

    // 6. DELETE /kegiatan/tanggal/{tanggal} (Hapus semua kegiatan di tanggal tersebut)
    public function destroyByTanggal($tanggal)
    {
        $this->pastikanTanggalValid($tanggal);

        Kegiatan::whereDate('tanggal_kegiatan', $tanggal)->delete();

        return redirect()->route('kegiatan.index')
            ->with('success', 'Semua kegiatan tanggal ' . Carbon::parse($tanggal)->format('d/m/Y') . ' berhasil dihapus.');
    }

    // === ENDPOINT 3: /kegiatan/{id} ===

    // 7. GET /kegiatan/{id} (Tampilkan detail 1 data + form edit)
    public function show($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        return view('kegiatan.show', compact('kegiatan'));
    }

    // 8. POST /kegiatan/{id} (Update 1 data)
    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->update($this->validated($request));

        return redirect()->route('kegiatan.show', $kegiatan->id)
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    // 9. DELETE /kegiatan/{id} (Hapus 1 data)
    public function destroy($id)
    {
        $kegiatan = Kegiatan::find($id);
        if ($kegiatan) {
            $kegiatan->delete();
        }

        return redirect()->route('kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    // === METHOD BANTU ===

    // Tanggal di URL harus berformat Y-m-d (contoh: 2026-12-20), kalau tidak -> 404
    private function pastikanTanggalValid($tanggal): void
    {
        $gagal = validator(['tanggal' => $tanggal], ['tanggal' => 'required|date_format:Y-m-d'])->fails();

        abort_if($gagal, 404);
    }

    // Validasi form + hitung total_menit dari waktu mulai & selesai
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nama_kegiatan'    => ['required', 'string', 'max:100'],
            'tanggal_kegiatan' => ['required', 'date'],
            'waktu_mulai'      => ['required', 'date_format:H:i'],
            'waktu_selesai'    => ['required', 'date_format:H:i', 'after:waktu_mulai'],
        ], [
            'waktu_selesai.after' => 'Waktu selesai harus setelah waktu mulai.',
        ]);

        $mulai   = Carbon::createFromFormat('H:i', $data['waktu_mulai']);
        $selesai = Carbon::createFromFormat('H:i', $data['waktu_selesai']);

        // Selisih dalam menit disimpan ke kolom total_menit (abs = selalu positif)
        $data['total_menit'] = (int) abs($mulai->diffInMinutes($selesai));

        return $data;
    }
}