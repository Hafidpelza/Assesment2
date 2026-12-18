<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $exercise->nama }} - HIDUP SEHAT</title>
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
    <main class="max-w-3xl w-full mx-auto px-6 py-8 flex-grow space-y-6">

        <!-- Kembali & Hapus (DELETE /exercise/{id}) -->
        <div class="flex justify-between items-center">
            <a href="{{ route('exercise.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#1B8736]">
                &larr; Kembali ke Daftar Exercise
            </a>

            <form action="{{ route('exercise.destroy', $exercise->id) }}" method="POST" onsubmit="return confirm('Yakin hapus gerakan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-red-50 text-red-600 border border-red-200 hover:bg-red-100">
                    Hapus Exercise
                </button>
            </form>
        </div>

        @if(session('success'))
            <div class="bg-[#E8F5E9] border border-[#A5D6A7] text-[#1B8736] px-4 py-3 rounded-xl text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <!-- Detail Data Exercise (GET /exercise/{id}) -->
        <div class="bg-[#F2FBF5] border border-[#D3EEDB] rounded-2xl p-6 space-y-4">
            <div>
                <a href="{{ route('exercise.kategori', $exercise->kategori) }}" class="text-[11px] font-bold uppercase tracking-wider text-[#1B8736] hover:underline">
                    {{ $exercise->kategori }}
                </a>
                <h1 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $exercise->nama }}</h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">{{ $exercise->deskripsi }}</p>
            </div>

            <div class="flex flex-wrap gap-2 text-xs font-semibold">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 border border-blue-200">{{ $exercise->intensitas }}</span>
                <span class="px-3 py-1 rounded-full bg-red-50 text-red-600 border border-red-200">{{ $exercise->durasi_detik }} Detik</span>
                <span class="px-3 py-1 rounded-full bg-sky-50 text-sky-700 border border-sky-200">{{ $exercise->tipe }}</span>
            </div>

            <div class="grid grid-cols-3 gap-4 pt-2 border-t border-[#D3EEDB] text-xs">
                <div>
                    <p class="text-[10px] font-bold uppercase text-slate-500">EST. BURN</p>
                    <p class="text-base font-extrabold text-slate-900">{{ $exercise->est_burn }} kcal/min</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase text-slate-500">HEART RATE</p>
                    <p class="text-base font-extrabold text-slate-900">{{ $exercise->heart_rate }} bpm</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase text-slate-500">CARDIO LOAD</p>
                    <p class="text-base font-extrabold text-slate-900">{{ $exercise->cardio_load }}%</p>
                </div>
            </div>

            <div class="text-xs text-slate-700">
                <strong>Primary Muscle:</strong> {{ $exercise->primary_muscle }} &bull;
                <strong>Secondary:</strong> {{ $exercise->secondary_muscles }}
            </div>
        </div>

        <!-- Form Edit Exercise (POST /exercise/{id}) -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900">Edit Data Exercise</h2>

            <form action="{{ route('exercise.update', $exercise->id) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="font-bold text-slate-700">Nama Gerakan</label>
                    <input type="text" name="nama" value="{{ $exercise->nama }}" required class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="font-bold text-slate-700">Kategori</label>
                        <input type="text" name="kategori" value="{{ $exercise->kategori }}" required class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="font-bold text-slate-700">Durasi (Detik)</label>
                        <input type="number" name="durasi_detik" value="{{ $exercise->durasi_detik }}" min="10" required class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="font-bold text-slate-700">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" required class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2">{{ $exercise->deskripsi }}</textarea>
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#1B8736] hover:bg-[#156d2b] text-white font-bold">
                    Simpan Perubahan
                </button>
            </form>
        </div>

    </main>

</body>
</html>