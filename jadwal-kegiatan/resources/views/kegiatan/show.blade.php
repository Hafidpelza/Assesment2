{{-- Memakai kerangka dari layouts/app.blade.php --}}
@extends('layouts.app')
@section('title', 'Detail Kegiatan')

@section('content')
<div class="flex justify-between items-center max-w-xl mt-4 mb-6">
    <h1 class="text-xl font-bold">Detail Kegiatan</h1>

    {{-- DELETE /kegiatan/{id} (hapus 1 data) --}}
    <form action="{{ route('kegiatan.destroy', $kegiatan->id) }}" method="POST"
          onsubmit="return confirm('Yakin hapus kegiatan ini?')">
        @csrf @method('DELETE')
        <button class="text-xs font-semibold text-red-600 border border-red-200 bg-red-50 rounded-lg px-3 py-1.5">Hapus Kegiatan</button>
    </form>
</div>

{{-- Detail data (GET /kegiatan/{id}) --}}
<div class="max-w-xl rounded-xl border p-5 shadow-sm text-sm">
    <dl class="grid grid-cols-3 gap-y-3">
        <dt class="text-gray-500">Nama Kegiatan</dt><dd class="col-span-2 font-semibold">{{ $kegiatan->nama_kegiatan }}</dd>
        <dt class="text-gray-500">Tanggal</dt>
        <dd class="col-span-2">
            <a href="{{ route('kegiatan.tanggal', $kegiatan->tanggal_kegiatan->format('Y-m-d')) }}" class="text-green-700 hover:underline">
                {{ $kegiatan->tanggal_kegiatan->format('d/m/Y') }}
            </a>
        </dd>
        <dt class="text-gray-500">Waktu</dt><dd class="col-span-2">{{ $kegiatan->rentang_waktu }}</dd>
        <dt class="text-gray-500">Total Waktu</dt><dd class="col-span-2">{{ $kegiatan->total_waktu }}</dd>
    </dl>
</div>

{{-- Form edit (POST /kegiatan/{id}) --}}
<div class="max-w-xl rounded-xl border p-5 shadow-sm mt-6">
    <h2 class="text-sm font-semibold mb-4">Edit Kegiatan</h2>

    @if ($errors->any())
        <div class="mb-3 rounded bg-red-100 text-red-700 text-xs px-3 py-2">
            <ul class="list-disc ml-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST" class="space-y-4 text-xs">
        @csrf
        {{-- old('x', $nilaiLama): pakai isian terakhir jika validasi gagal, kalau tidak pakai data dari database --}}
        <label class="block">Nama Kegiatan
            <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}"
                   class="mt-1 w-full rounded bg-gray-100 px-3 py-2">
        </label>
        <label class="block">Tanggal Kegiatan
            <input type="date" name="tanggal_kegiatan"
                   value="{{ old('tanggal_kegiatan', $kegiatan->tanggal_kegiatan->format('Y-m-d')) }}"
                   class="mt-1 w-full rounded bg-gray-100 px-3 py-2">
        </label>
        <div class="grid grid-cols-2 gap-4">
            <label class="block">Waktu Mulai
                <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai', substr($kegiatan->waktu_mulai, 0, 5)) }}"
                       class="mt-1 w-full rounded bg-gray-100 px-3 py-2">
            </label>
            <label class="block">Waktu Selesai
                <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai', substr($kegiatan->waktu_selesai, 0, 5)) }}"
                       class="mt-1 w-full rounded bg-gray-100 px-3 py-2">
            </label>
        </div>
        <div class="flex gap-3">
            <button class="rounded-lg bg-green-700 hover:bg-green-800 text-white px-5 py-2 font-semibold">Simpan Perubahan</button>
            <a href="{{ route('kegiatan.index') }}" class="rounded-lg border px-5 py-2">Kembali</a>
        </div>
    </form>
</div>
@endsection