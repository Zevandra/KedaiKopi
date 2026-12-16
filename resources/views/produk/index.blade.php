@extends('layouts.app')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Master Barang (Produk)</h3>
        <a href="/laporan?menu=dashboard" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Barang --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold bg-white">Tambah Barang Baru</div>
        <div class="card-body">
            <form action="{{ route('produk.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Matcha Powder" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" class="form-control" min="0" value="15000" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="stok_minimum" class="form-control" min="0" value="5" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select">
                        @foreach ($kategori as $k)
                            @php $idKat = $k->id_kategori ?? $k->id ?? ''; $namaKat = $k->nama_kategori ?? $k->nama ?? '-'; @endphp
                            <option value="{{ $idKat }}">{{ $namaKat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Satuan</label>
                    <select name="id_satuan" class="form-select">
                        @foreach ($satuan as $s)
                            @php $idSat = $s->id_satuan ?? $s->id_satuan_barang ?? $s->id ?? ''; $namaSat = $s->nama_satuan ?? $s->nama ?? '-'; @endphp
                            <option value="{{ $idSat }}">{{ $namaSat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-9 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter Status & Tabel Barang --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-bold">Daftar Barang</span>
            <div class="btn-group btn-group-sm">
                <a href="{{ route('produk.index', ['status' => 'semua']) }}" class="btn {{ $filter == 'semua' ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                <a href="{{ route('produk.index', ['status' => 'aktif']) }}" class="btn {{ $filter == 'aktif' ? 'btn-success' : 'btn-outline-success' }}">Aktif</a>
                <a href="{{ route('produk.index', ['status' => 'nonaktif']) }}" class="btn {{ $filter == 'nonaktif' ? 'btn-secondary' : 'btn-outline-secondary' }}">Nonaktif</a>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga Jual</th>
                        <th>Stok Min</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $p)
                    <tr>
                        <td>{{ $p->id_produk }}</td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                        <td>{{ $p->stok_minimum }}</td>
                        <td>
                            @if ($p->status === 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('produk.toggleStatus', $p->id_produk) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $p->status === 'aktif' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                    {{ $p->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Tidak ada data barang untuk filter ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection