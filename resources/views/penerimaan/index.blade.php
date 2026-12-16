@extends('layouts.app')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Penerimaan Barang (Cicilan / Bertahap)</h3>
        <div class="d-flex gap-2">
            <a href="/laporan?menu=dashboard" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
            <a href="{{ route('pengadaan.index') }}" class="btn btn-primary btn-sm">Ke Halaman Pengadaan</a>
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
        <div class="card-header fw-bold bg-white">Antrean Pengadaan Menunggu Penerimaan</div>
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Faktur</th>
                        <th>Pemasok</th>
                        <th>Produk & Gudang</th>
                        <th>Pesan</th>
                        <th>Sudah Datang</th>
                        <th>Sisa</th>
                        <th>Status</th>
                        <th style="width: 340px;">Terima Barang Sekarang</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($antrean as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->no_faktur }}</strong><br>
                            <small class="text-muted">{{ $item->tanggal_pesan }}</small>
                        </td>
                        <td>{{ $item->nama_pemasok }}</td>
                        <td>
                            {{ $item->nama_produk }}<br>
                            <small class="text-muted">{{ $item->nama_gudang }}</small>
                        </td>
                        <td>{{ $item->jumlah_pesan }}</td>
                        <td>{{ $item->sudah_diterima }}</td>
                        <td><span class="badge bg-warning text-dark">{{ $item->sisa_belum_datang }}</span></td>
                        <td><span class="badge bg-warning text-dark">Pending</span></td>
                        <td>
                            <form action="{{ route('penerimaan.store') }}" method="POST" class="row g-2">
                                @csrf
                                <input type="hidden" name="id_pembelian" value="{{ $item->id_pembelian }}">
                                <input type="hidden" name="id_produk" value="{{ $item->id_produk }}">
                                <input type="hidden" name="id_gudang" value="{{ $item->id_gudang }}">
                                <input type="hidden" name="sisa_maksimal" value="{{ $item->sisa_belum_datang }}">

                                <div class="col-6">
                                    <input type="date" name="tanggal_terima" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-6">
                                    <select name="id_pegawai" class="form-select form-select-sm" required>
                                        @foreach ($pegawai as $pg)
                                            <option value="{{ $pg->id_pegawai }}">{{ $pg->nama_lengkap }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-5">
                                    <input type="number" name="jumlah_terima" class="form-control form-control-sm" min="1" max="{{ $item->sisa_belum_datang }}" placeholder="Jml datang" required>
                                </div>
                                <div class="col-7">
                                    <input type="number" name="harga_beli" class="form-control form-control-sm" placeholder="Harga Beli (Rp)" min="0">
                                </div>
                                <div class="col-12">
                                    <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Ket. (opsional)">
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success btn-sm w-100">Catat Penerimaan</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-3">Semua pengadaan sudah diterima penuh.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-bold bg-white">Riwayat Penerimaan Barang Masuk</div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Terima</th>
                        <th>Tanggal</th>
                        <th>No. Faktur PO</th>
                        <th>Produk</th>
                        <th>Gudang</th>
                        <th>Jml Diterima</th>
                        <th>Penerima</th>
                        <th>Status PO</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $r)
                    <tr>
                        <td>{{ $r->no_penerimaan }}</td>
                        <td>{{ $r->tanggal_terima }}</td>
                        <td>{{ $r->no_faktur }}</td>
                        <td>{{ $r->nama_produk }}</td>
                        <td>{{ $r->nama_gudang }}</td>
                        <td><span class="badge bg-success">+{{ $r->jumlah_terima }}</span></td>
                        <td>{{ $r->nama_pegawai }}</td>
                        <td>
                            @if (($r->status ?? '') == 'diterima')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td>{{ $r->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-3">Belum ada riwayat penerimaan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection