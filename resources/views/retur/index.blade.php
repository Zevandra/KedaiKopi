@extends('layouts.app')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Retur Pembelian (Pengembalian ke Pemasok)</h3>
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

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold bg-white">Input Retur Pembelian Baru</div>
        <div class="card-body">
            <form action="{{ route('retur.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">No. Retur</label>
                        <input type="text" name="no_retur" class="form-control" value="RT-{{ date('Ymd-His') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Retur</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pilih Item Pembelian (Faktur - Produk - Pemasok)</label>
                        <select name="id_detail_pembelian" class="form-select" required>
                            @foreach ($itemPembelian as $item)
                                <option value="{{ $item->id_detail_pembelian }}">
                                    {{ $item->no_faktur }} | {{ $item->nama_produk }} ({{ $item->nama_gudang }}) - {{ $item->nama_pemasok }} [Beli: {{ $item->jumlah }}]
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Pegawai</label>
                        <select name="id_pegawai" class="form-select" required>
                            @foreach ($pegawai as $pg)
                                <option value="{{ $pg->id_pegawai }}">{{ $pg->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Jumlah Retur</label>
                        <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">Alasan Retur</label>
                        <input type="text" name="alasan" class="form-control" placeholder="Contoh: Kemasan rusak / kadaluarsa" maxlength="200">
                    </div>
                </div>
                <button type="submit" class="btn btn-warning mt-3 fw-semibold">Simpan Retur</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-bold bg-white">Riwayat Retur Pembelian</div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Retur</th>
                        <th>Tanggal</th>
                        <th>No. Faktur PO</th>
                        <th>Produk</th>
                        <th>Gudang</th>
                        <th>Jumlah</th>
                        <th>Pegawai</th>
                        <th>Alasan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $r)
                        <tr>
                            <td><strong>{{ $r->no_retur }}</strong></td>
                            <td>{{ $r->tanggal }}</td>
                            <td>{{ $r->no_faktur }}</td>
                            <td>{{ $r->nama_produk }}</td>
                            <td>{{ $r->nama_gudang }}</td>
                            <td><span class="badge bg-danger">-{{ $r->jumlah }}</span></td>
                            <td>{{ $r->nama_pegawai }}</td>
                            <td>{{ $r->alasan ?? '-' }}</td>
                            <td>
                                <form action="{{ route('retur.destroy', $r->id_retur) }}" method="POST" onsubmit="return confirm('Hapus data retur ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">Belum ada riwayat retur pembelian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection