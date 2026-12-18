<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori {{ $kategori }} - HIDUP SEHAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFFFFF; }
    </style>
</head>
<body class="text-slate-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-100 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('exercise.index') }}" class="font-extrabold text-[#1B8736] tracking-wide text-base">
                HIDUP SEHAT
            </a>

            <div class="hidden md:flex items-center gap-8 text-xs font-medium text-slate-500">
                <a href="{{ route('exercise.index') }}" class="text-[#1B8736] font-bold border-b-2 border-[#1B8736] py-5">Exercise</a>
                <a href="{{ route('kegiatan.index') }}" class="hover:text-[#1B8736] transition">Schedule</a>
                <a href="{{ route('asupan-makanan.index') }}" class="hover:text-[#1B8736] transition">Asupan Makanan</a>
            </div>

            <div class="w-8 h-8 rounded-full bg-slate-800 text-white flex items-center justify-center text-xs font-bold">
                MQ
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-4xl w-full mx-auto px-6 py-8 flex-grow space-y-6">

        <!-- Header & Hapus Semua per Kategori (DELETE /exercise/kategori/{kategori}) -->
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <a href="{{ route('exercise.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#1B8736]">
                    &larr; Kembali ke Semua Exercise
                </a>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">Kategori: {{ $kategori }}</h1>
            </div>

            @if($exercises->isNotEmpty())
                <form action="{{ route('exercise.destroyByKategori', $kategori) }}" method="POST" onsubmit="return confirm('Yakin hapus semua gerakan di kategori ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-2 text-xs font-semibold rounded-lg bg-red-50 text-red-600 border border-red-200 hover:bg-red-100">
                        Hapus Semua Kategori {{ $kategori }}
                    </button>
                </form>
            @endif
        </div>

        @if(session('success'))
            <div class="bg-[#E8F5E9] border border-[#A5D6A7] text-[#1B8736] px-4 py-3 rounded-xl text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Tambah Cepat (POST /exercise/kategori/{kategori}) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900">Tambah Cepat ke Kategori {{ $kategori }}</h2>

            <form action="{{ route('exercise.storeKategori', $kategori) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="font-bold text-slate-700">Nama Gerakan</label>
                        <input type="text" name="nama" placeholder="Contoh: Jumping Jack" required class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700">Durasi (Detik)</label>
                        <input type="number" name="durasi_detik" value="60" min="10" required class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="font-bold text-slate-700">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" placeholder="Deskripsi singkat gerakan..." required class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2"></textarea>
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#1B8736] hover:bg-[#156d2b] text-white font-bold">
                    + Tambah ke {{ $kategori }}
                </button>
            </form>
        </div>

        <!-- Daftar Exercise per Kategori (GET /exercise/kategori/{kategori}) -->
        <div class="space-y-3">
            <h2 class="text-sm font-extrabold text-slate-900">Daftar Gerakan ({{ $exercises->count() }})</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse($exercises as $item)
                    <div class="p-4 bg-white border border-slate-200 rounded-xl flex flex-col justify-between gap-3">
                        <div>
                            <div class="flex justify-between items-start gap-2">
                                <h3 class="text-sm font-extrabold text-slate-900">{{ $item->nama }}</h3>
                                <span class="text-[11px] font-bold text-[#1B8736] bg-[#E8F5E9] px-2.5 py-0.5 rounded-full">
                                    {{ $item->durasi_detik }}s
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1">{{ $item->deskripsi }}</p>
                            <p class="text-[11px] text-slate-500 mt-2">
                                Burn: <strong>{{ $item->est_burn }} kcal/min</strong> &bull; Primary: <strong>{{ $item->primary_muscle }}</strong>
                            </p>
                        </div>

                        <div class="pt-2.5 border-t border-slate-100 flex items-center gap-4 text-xs font-semibold">
                            <a href="{{ route('exercise.index', ['id' => $item->id]) }}" class="text-slate-600 hover:underline">
                                Tampilkan
                            </a>
                            <a href="{{ route('exercise.show', $item->id) }}" class="text-[#1B8736] hover:underline">
                                Detail / Edit
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="sm:col-span-2 text-center py-10 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                        <p class="text-xs font-semibold text-slate-500">Belum ada gerakan pada kategori {{ $kategori }}.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </main>

</body>
</html>