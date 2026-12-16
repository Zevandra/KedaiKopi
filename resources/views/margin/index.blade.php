@extends('layouts.app')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Margin Penjualan</h3>
        <a href="/laporan?menu=dashboard" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    {{-- Form Tambah Margin --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold bg-white">Tambah Margin Baru (Otomatis Aktif via SP)</div>
        <div class="card-body">
            <form action="{{ route('margin.store') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Persentase Margin (%)</label>
                    <input type="number" step="0.01" name="persen" class="form-control" placeholder="Contoh: 15" min="0" max="100" required>
                </div>
                <div class="col-md-8">
                    <button type="submit" class="btn btn-primary">Simpan & Aktifkan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Riwayat Margin --}}
    <div class="card shadow-sm">
        <div class="card-header fw-bold bg-white">Daftar Margin Penjualan</div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Persentase Margin</th>
                        <th>Status</th>
                        <th>Dibuat Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($margins as $m)
                    <tr>
                        <td>{{ $m->id_margin }}</td>
                        <td class="fw-bold">{{ $m->persen }}%</td>
                        <td>
                            @if ($m->status === 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>{{ $m->created_at }}</td>
                        <td>
                            @if ($m->status !== 'aktif')
                                <form action="{{ route('margin.aktifkan', $m->id_margin) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success">Aktifkan</button>
                                </form>
                            @else
                                <span class="text-muted small">Sedang digunakan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada data margin.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection