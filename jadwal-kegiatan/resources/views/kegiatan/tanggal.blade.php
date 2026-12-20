{{-- Memakai kerangka dari layouts/app.blade.php --}}
@extends('layouts.app')
@section('title', 'Kegiatan Tanggal ' . \Carbon\Carbon::parse($tanggal)->format('d/m/Y'))

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mt-4 mb-6">
    <div>
        <a href="{{ route('kegiatan.index') }}" class="text-xs font-semibold text-gray-500 hover:text-green-700">&larr; Kembali ke Semua Kegiatan</a>
        <h1 class="text-xl font-bold mt-1">Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</h1>
        <p class="text-xs text-gray-500">{{ $kegiatans->count() }} kegiatan &bull; total {{ $totalDurasi }}</p>
    </div>

    {{-- DELETE /kegiatan/tanggal/{tanggal} (hapus semua kegiatan di tanggal ini) --}}
    @if ($kegiatans->isNotEmpty())
        <form action="{{ route('kegiatan.destroyByTanggal', $tanggal) }}" method="POST"
              onsubmit="return confirm('Yakin hapus semua kegiatan di tanggal ini?')">
            @csrf @method('DELETE')
            <button class="text-xs font-semibold text-red-600 border border-red-200 bg-red-50 rounded-lg px-3 py-2">Hapus Semua di Tanggal Ini</button>
        </form>
    @endif
</div>

{{-- Form tambah cepat (POST /kegiatan/tanggal/{tanggal}) --}}
<div class="rounded-xl border p-5 shadow-sm max-w-xl">
    <p class="text-sm font-semibold mb-4">Tambah Cepat ke Tanggal Ini</p>

    @if ($errors->any())
        <div class="mb-3 rounded bg-red-100 text-red-700 text-xs px-3 py-2">
            <ul class="list-disc ml-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('kegiatan.storeTanggal', $tanggal) }}" method="POST" class="space-y-4 text-xs">
        @csrf
        <label class="block">Nama Kegiatan
            <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" placeholder="Chest Day"
                   class="mt-1 w-full rounded bg-gray-100 px-3 py-2">
        </label>
        <div class="grid grid-cols-2 gap-4">
            <label class="block">Waktu Mulai
                <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai') }}" class="mt-1 w-full rounded bg-gray-100 px-3 py-2">
            </label>
            <label class="block">Waktu Selesai
                <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai') }}" class="mt-1 w-full rounded bg-gray-100 px-3 py-2">
            </label>
        </div>
        <button class="rounded-lg bg-green-700 hover:bg-green-800 text-white px-5 py-2 font-semibold">+ Tambah ke Tanggal Ini</button>
    </form>
</div>

{{-- Daftar kegiatan pada tanggal ini (GET /kegiatan/tanggal/{tanggal}) --}}
<div class="rounded-xl bg-green-50 p-5 mt-8">
    <p class="text-sm font-semibold mb-3">Daftar Kegiatan ({{ $kegiatans->count() }})</p>
    <div class="overflow-x-auto bg-white rounded-lg">
        <table class="w-full text-xs">
            <thead class="bg-green-100 text-green-700 text-[10px] uppercase">
                <tr>
                    <th class="px-4 py-2 text-left">Nama Kegiatan</th>
                    <th class="px-4 py-2 text-left">Waktu Kegiatan</th>
                    <th class="px-4 py-2 text-left">Total Waktu Kegiatan</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kegiatans as $k)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $k->nama_kegiatan }}</td>
                        <td class="px-4 py-3">{{ $k->rentang_waktu }}</td>
                        <td class="px-4 py-3">{{ $k->total_waktu }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('kegiatan.show', $k->id) }}" class="text-green-600 font-semibold">Detail / Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-gray-400">Belum ada kegiatan pada tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection