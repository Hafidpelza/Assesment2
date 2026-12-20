<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Harian - Hidup Sehat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a href="{{ route('asupan-makanan.index') }}" class="navbar-brand mb-0 h1">Aplikasi Hidup Sehat</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Rekap & Target Kalori Harian</h2>
            <a href="{{ route('asupan-makanan.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-4 shadow-sm" style="max-width: 520px;">
            <div class="card-body">
                <form action="{{ route('asupan-makanan.target.store') }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="number" name="target_kalori_harian" step="1" min="100" max="20000"
                           class="form-control" placeholder="Target kalori/hari (mis. 2000)"
                           value="{{ $targetKalori ?? '' }}" required>
                    <button type="submit" class="btn btn-success">Simpan Target</button>
                </form>

                @if(!empty($targetKalori))
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <span>Target aktif: <strong>{{ $targetKalori }} kkal</strong></span>
                        <form action="{{ route('asupan-makanan.target.destroy') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Reset Target</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jumlah Item</th>
                            <th>Total Kalori Harian</th>
                            @if(!empty($targetKalori))
                                <th>Status Target</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekap as $row)
                        <tr>
                            <td>{{ date('d/m/Y', strtotime($row->tanggal_konsumsi)) }}</td>
                            <td>{{ $row->jumlah_item }}</td>
                            <td><strong>{{ $row->total_kalori_harian }} kkal</strong></td>
                            @if(!empty($targetKalori))
                                <td>
                                    @if($row->total_kalori_harian <= $targetKalori)
                                        <span class="badge bg-success">Aman</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Melebihi Target</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">Belum ada data rekap.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>