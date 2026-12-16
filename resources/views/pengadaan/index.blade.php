@extends('layouts.app')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Pengadaan Barang (Restock Gudang)</h3>
        <div class="d-flex gap-2">
            <a href="/laporan?menu=dashboard" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
            <a href="{{ route('penerimaan.index') }}" class="btn btn-success btn-sm">Ke Halaman Penerimaan</a>
        </div>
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

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold bg-white">Input Pengadaan Baru</div>
        <div class="card-body">
            <form action="{{ route('pengadaan.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">No. Faktur</label>
                        <input type="text" name="no_faktur" class="form-control" value="PB-{{ date('Ymd-His') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Pemasok</label>
                        <select name="id_pemasok" class="form-select" required>
                            @foreach ($pemasok as $pm)
                                <option value="{{ $pm->id_pemasok }}">{{ $pm->nama_pemasok }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Pegawai Penerima</label>
                        <select name="id_pegawai" class="form-select" required>
                            @foreach ($pegawai as $pg)
                                <option value="{{ $pg->id_pegawai }}">{{ $pg->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Produk</label>
                        <select name="id_produk" class="form-select" required>
                            @foreach ($produk as $pr)
                                <option value="{{ $pr->id_produk }}">{{ $pr->nama_produk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Gudang Tujuan</label>
                        <select name="id_gudang" class="form-select" required>
                            @foreach ($gudang as $gd)
                                <option value="{{ $gd->id_gudang }}">{{ $gd->nama_gudang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" value="10" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Harga Beli Satuan (Rp)</label>
                        <input type="number" name="harga_beli" class="form-control" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Simpan Pengadaan</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-bold bg-white">Riwayat Pengadaan & Status Stok</div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Pemasok</th>
                        <th>Produk</th>
                        <th>Gudang</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Stok Kini</th>
                        <th>Status</th>
                        <th>Aksi</th>
                        <th>Keterangan Penerimaan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengadaan as $row)
                    <tr>
                        <td>{{ $row->no_faktur }}</td>
                        <td>{{ $row->tanggal }}</td>
                        <td>{{ $row->nama_pemasok }}</td>
                        <td>{{ $row->nama_produk }}</td>
                        <td>{{ $row->nama_gudang }}</td>
                        <td>{{ $row->jumlah }}</td>
                        <td>Rp {{ number_format($row->subtotal, 0, ',', '.') }}</td>
                        <td>{{ $row->stok_sekarang }}</td>
                        <td>
                            @if (($row->sisa_belum_datang ?? 0) > 0)
                                <span class="badge bg-warning text-dark">
                                    Sisa {{ $row->sisa_belum_datang }} belum diambil
                                </span>
                            @else
                                <span class="badge bg-success">Sudah Diterima Semua</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $row->status_stok == 'Stok Aman' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $row->status_stok }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('pengadaan.destroy', $row->id_pembelian) }}" method="POST" onsubmit="return confirm('Hapus pengadaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection