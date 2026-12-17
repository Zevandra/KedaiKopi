<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk & Kategori Harga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Manajemen Produk</h3>
        <a href="{{ url('/laporan') }}" class="btn btn-secondary btn-sm">Ke Halaman Laporan</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as$error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Filter Status --}}
    <div class="mb-3">
        <a href="{{ route('produk.index', ['status' => 'semua']) }}" class="btn btn-sm {{ ($filter ?? 'semua') === 'semua' ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
        <a href="{{ route('produk.index', ['status' => 'aktif']) }}" class="btn btn-sm {{ ($filter ?? '') === 'aktif' ? 'btn-primary' : 'btn-outline-primary' }}">Aktif</a>
        <a href="{{ route('produk.index', ['status' => 'nonaktif']) }}" class="btn btn-sm {{ ($filter ?? '') === 'nonaktif' ? 'btn-primary' : 'btn-outline-primary' }}">Nonaktif</a>
    </div>

    {{-- Form Tambah Produk --}}
    <div class="card mb-4">
        <div class="card-header">Tambah Produk Baru</div>
        <div class="card-body">
            <form action="{{ route('produk.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Harga Jual</label>
                    <input type="number" step="0.01" name="harga_jual" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="stok_minimum" class="form-control" value="0" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif">aktif</option>
                        <option value="nonaktif">nonaktif</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success btn-sm">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Produk --}}
    <div class="card mb-4">
        <div class="card-header">Daftar Produk</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Harga Jual</th>
                        <th>Rekomendasi Margin</th>
                        <th>Stok Min</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as$p)
                        <tr>
                            <td>{{ $p->id_produk }}</td>
                            <td>{{ $p->kode_produk ?? '-' }}</td>
                            <td>{{ $p->nama_produk }}</td>
                            <td>Rp {{ number_format($p->harga_jual ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($p->harga_rekomendasi_margin ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $p->stok_minimum ?? 0 }}</td>
                            <td>{{ $p->status ?? '-' }}</td>
                            <td>
                                <form action="{{ route('produk.toggleStatus', $p->id_produk) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning">Ubah Status</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel VIEW: v_kategori_harga --}}
    <div class="card">
        <div class="card-header">Kategori Harga Produk (<code>v_kategori_harga</code>)</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga Jual</th>
                        <th>Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori_harga ?? [] as $item)
                        <tr>
                            <td>{{ $item->nama_produk }}</td>
                            <td>Rp {{ number_format($item->harga_jual ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $item->kategori }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data pada view <code>v_kategori_harga</code>.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>