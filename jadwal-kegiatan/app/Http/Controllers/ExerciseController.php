<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    // === ENDPOINT 1: /exercise ===

    // 1. GET /exercise (Tampilkan semua data)
    public function index(Request $request)
    {
        $exercises = Exercise::latest()->get();
        $activeExercise = $request->has('id')
            ? Exercise::find($request->id)
            : $exercises->first();

        return view('exercise.index', compact('exercises', 'activeExercise'));
    }

    // 2. POST /exercise (Tambah data baru)
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'durasi_detik' => 'required|integer|min:10',
            'deskripsi' => 'required|string',
        ]);

        $exercise = Exercise::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'durasi_detik' => $request->durasi_detik,
            'deskripsi' => $request->deskripsi,
            'intensitas' => 'Medium Intensity',
            'tipe' => 'Bodyweight',
            'est_burn' => 10,
            'heart_rate' => 135,
            'cardio_load' => 75,
            'primary_muscle' => 'Full Body',
            'secondary_muscles' => 'Core, Legs, Arms',
        ]);

        return redirect()->route('exercise.index', ['id' => $exercise->id])
            ->with('success', 'Gerakan exercise berhasil ditambahkan!');
    }

    // 3. DELETE /exercise (Hapus semua data)
    public function destroyAll()
    {
        Exercise::truncate();

        return redirect()->route('exercise.index')
            ->with('success', 'Semua gerakan exercise berhasil dihapus.');
    }

    // === ENDPOINT 2: /exercise/kategori/{kategori} ===

    // 4. GET /exercise/kategori/{kategori} (Filter berdasarkan kategori)
    public function byKategori($kategori)
    {
        $exercises = Exercise::where('kategori', $kategori)->latest()->get();

        return view('exercise.kategori', compact('exercises', 'kategori'));
    }

    // 5. POST /exercise/kategori/{kategori} (Tambah cepat ke kategori tersebut)
    public function storeByKategori(Request $request, $kategori)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'durasi_detik' => 'required|integer|min:10',
            'deskripsi' => 'required|string',
        ]);

        Exercise::create([
            'nama' => $request->nama,
            'kategori' => $kategori,
            'durasi_detik' => $request->durasi_detik,
            'deskripsi' => $request->deskripsi,
            'intensitas' => 'Medium Intensity',
            'tipe' => 'Bodyweight',
            'est_burn' => 10,
            'heart_rate' => 135,
            'cardio_load' => 75,
            'primary_muscle' => 'Full Body',
            'secondary_muscles' => 'Core, Legs, Arms',
        ]);

        return redirect()->route('exercise.kategori', $kategori)
            ->with('success', "Gerakan berhasil ditambahkan ke kategori $kategori!");
    }

    // 6. DELETE /exercise/kategori/{kategori} (Hapus semua data di kategori tersebut)
    public function destroyByKategori($kategori)
    {
        Exercise::where('kategori', $kategori)->delete();

        return redirect()->route('exercise.index')
            ->with('success', "Semua gerakan kategori $kategori berhasil dihapus.");
    }

    // === ENDPOINT 3: /exercise/{id} ===

    // 7. GET /exercise/{id} (Tampilkan detail 1 data)
    public function show($id)
    {
        $exercise = Exercise::findOrFail($id);

        return view('exercise.show', compact('exercise'));
    }

    // 8. POST /exercise/{id} (Update 1 data)
    public function update(Request $request, $id)
    {
        $exercise = Exercise::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'durasi_detik' => 'required|integer|min:10',
            'deskripsi' => 'required|string',
        ]);

        $exercise->update([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'durasi_detik' => $request->durasi_detik,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('exercise.show', $exercise->id)
            ->with('success', 'Data exercise berhasil diperbarui!');
    }

    // 9. DELETE /exercise/{id} (Hapus 1 data)
    public function destroy($id)
    {
        $exercise = Exercise::find($id);
        if ($exercise) {
            $exercise->delete();
        }

        return redirect()->route('exercise.index')
            ->with('success', 'Gerakan exercise berhasil dihapus.');
    }
}