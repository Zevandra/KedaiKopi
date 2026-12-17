<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Transaksi Kedai Kopi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Laporan Inventaris & Penjualan</h3>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary btn-sm">Ke Halaman Produk</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="alert alert-info">
        Margin Aktif Saat Ini: <strong>{{ $marginAktif ?? 0 }}%</strong>
    </div>

    {{-- Stok Gudang (v_stok_gudang) --}}
    <div class="card mb-4">
        <div class="card-header">Stok Gudang (<code>v_stok_gudang</code>)</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID Produk</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Gudang</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Harga Jual</th>
                        <th>Status Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stok_gudang ?? [] as $sg)
                        <tr>
                            <td>{{ $sg->id_produk ?? '-' }}</td>
                            <td>{{ $sg->kode_produk ?? '-' }}</td>
                            <td>{{ $sg->nama_produk ?? '-' }}</td>
                            <td>{{ $sg->nama_gudang ?? '-' }}</td>
                            <td>{{ $sg->stok_saat_ini ?? 0 }}</td>
                            <td>{{ $sg->stok_minimum ?? 0 }}</td>
                            <td>Rp {{ number_format($sg->harga_jual ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $sg->status_stok ?? ($sg->{'status stok'} ?? '-') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data stok gudang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Peringatan Stok (v_peringatan_stok) --}}
    <div class="card mb-4">
        <div class="card-header">Peringatan Stok Produk (<code>v_peringatan_stok</code>)</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID Produk</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Gudang</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Status Peringatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peringatan_stok ?? [] as $ps)
                        <tr>
                            <td>{{ $ps->id_produk ?? '-' }}</td>
                            <td>{{ $ps->kode_produk ?? '-' }}</td>
                            <td>{{ $ps->nama_produk ?? '-' }}</td>
                            <td>{{ $ps->nama_gudang ?? '-' }}</td>
                            <td>{{ $ps->stok_saat_ini ?? 0 }}</td>
                            <td>{{ $ps->stok_minimum ?? 0 }}</td>
                            <td>{{ $ps->status_peringatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data peringatan stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Update Harga Jual (memanggil sp_update_harga_jual di controller) --}}
    <div class="card mb-4">
        <div class="card-header">Update Harga Jual Produk</div>
        <div class="card-body">
            <form action="{{ url('/laporan/update-harga') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-5">
                    <label class="form-label">ID Produk</label>
                    <input type="number" name="id_produk" class="form-control" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Harga Baru</label>
                    <input type="number" step="0.01" name="harga_baru" class="form-control" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Riwayat Penjualan (penjualan) --}}
    <div class="card mb-4">
        <div class="card-header">Riwayat Transaksi Penjualan</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>No Nota</th>
                        <th>Waktu</th>
                        <th>Metode</th>
                        <th>Margin (%)</th>
                        <th>Subtotal</th>
                        <th>PPN (10%)</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat_penjualan ?? [] as $trx)
                        <tr>
                            <td>{{ $trx->id_penjualan }}</td>
                            <td>{{ $trx->no_nota ?? '-' }}</td>
                            <td>{{ $trx->waktu ?? '-' }}</td>
                            <td>{{ $trx->metode_bayar ?? '-' }}</td>
                            <td>{{ $trx->margin_persen ?? 0 }}%</td>
                            <td>Rp {{ number_format($trx->subtotal ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->ppn ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($trx->total ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ url('/laporan/hapus/' . $trx->id_penjualan) }}" class="btn btn-sm btn-danger" onclick="return confirm('Batalkan transaksi ini?')">Hapus</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada transaksi penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel VIEW: v_laporan_penjualan --}}
    <div class="card">
        <div class="card-header">Detail Laporan Penjualan (<code>v_laporan_penjualan</code>)</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Waktu Transaksi</th>
                        <th>Nama Kasir</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Beli</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan_penjualan ?? [] as $lap)
                        <tr>
                            <td>{{ $lap->ID_Transaksi }}</td>
                            <td>{{ $lap->Waktu_Transaksi }}</td>
                            <td>{{ $lap->Nama_Kasir }}</td>
                            <td>{{ $lap->Nama_Barang }}</td>
                            <td>{{ $lap->Jumlah_Beli }}</td>
                            <td>{{ $lap->Subtotal }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data laporan penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>