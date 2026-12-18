<?php

namespace App\Http\Controllers;

use App\Models\AsupanMakanan;
use Illuminate\Http\Request;

class AsupanMakananController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_makanan'      => 'required|string|max:255',
            'porsi'             => 'required|numeric|min:0.01',
            'satuan'            => 'required|string|max:50',
            'kalori_per_satuan' => 'required|numeric|min:0',
            'tanggal_konsumsi'  => 'required|date',
            'catatan'           => 'nullable|string',
        ];
    }

    // Endpoint 1: GET /asupan-makanan
    public function index(Request $request)
    {
        $query = AsupanMakanan::query();

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_konsumsi', $request->tanggal);
        }

        $asupan = $query->latest('tanggal_konsumsi')->latest('id')->get();
        $totalKalori = $asupan->sum('total_kalori');

        return view('asupan-makanan.index', compact('asupan', 'totalKalori'));
    }

    public function create()
    {
        return view('asupan-makanan.create');
    }

    // Endpoint 2: POST /asupan-makanan
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $validated['total_kalori'] = $validated['porsi'] * $validated['kalori_per_satuan'];

        AsupanMakanan::create($validated);

        return redirect()
            ->route('asupan-makanan.index')
            ->with('success', '✅ Data berhasil ditambahkan!');
    }

    public function show(AsupanMakanan $asupanMakanan)
    {
        return view('asupan-makanan.show', compact('asupanMakanan'));
    }

    public function edit(AsupanMakanan $asupanMakanan)
    {
        return view('asupan-makanan.edit', compact('asupanMakanan'));
    }

    // Endpoint 3: PUT/PATCH /asupan-makanan/{asupanMakanan}
    public function update(Request $request, AsupanMakanan $asupanMakanan)
    {
        $validated = $request->validate($this->rules());
        $validated['total_kalori'] = $validated['porsi'] * $validated['kalori_per_satuan'];

        $asupanMakanan->update($validated);

        return redirect()
            ->route('asupan-makanan.index')
            ->with('success', '✅ Data berhasil diperbarui!');
    }

    public function destroy(AsupanMakanan $asupanMakanan)
    {
        $asupanMakanan->delete();

        return redirect()
            ->route('asupan-makanan.index')
            ->with('success', '✅ Data berhasil dihapus!');
    }
}