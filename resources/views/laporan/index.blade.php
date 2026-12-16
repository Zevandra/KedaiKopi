@extends('layouts.app')

@section('konten')
<div class="row justify-content-center">
    <div class="col-12">

        <!-- KONDISI 1: HALAMAN DASHBOARD -->
        @if($menu == 'dashboard')
            <div class="mb-4">
                <h3 class="fw-bold text-primary mb-2">Dashboard Utama</h3>
                <p class="text-muted">Selamat datang di sistem informasi kedai kopi</p>
                <p class="text-muted small">Gunakan menu di sebelah kiri untuk mengakses fitur-fitur sistem.</p>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card bg-primary text-white border-0 shadow-sm">
                        <div class="card-body py-4">
                            <h6 class="card-title text-uppercase fw-semibold mb-2">Total Jenis Barang di Gudang</h6>
                            <h2 class="mb-0 fw-bold">{{ count($stok_gudang) }} <span class="fs-6 fw-normal">Item</span></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card bg-success text-white border-0 shadow-sm">
                        <div class="card-body py-4">
                            <h6 class="card-title text-uppercase fw-semibold mb-2">Total Transaksi Selesai</h6>
                            <h2 class="mb-0 fw-bold">{{ count($riwayat_penjualan) }} <span class="fs-6 fw-normal">Nota</span></h2>
                        </div>
                    </div>
                </div>
            </div>

        <!-- KONDISI 2: DATA BARANG & STOK GUDANG -->
        @elseif($menu == 'barang')
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Data Barang & Stok Gudang</h5>
                </div>
                <div class="card-body">
                    @php
                        $firstRow  = collect($stok_gudang)->first();
                        $kolomStok = $firstRow ? array_keys((array) $firstRow) : [];
                    @endphp
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    @foreach($kolomStok as $col)
                                        <th>{{ ucwords(str_replace('_', ' ', $col)) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stok_gudang as $item)
                                    <tr>
                                        @foreach($kolomStok as $col)
                                            <td>{{ $item->$col ?? '-' }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <!-- KONDISI 3: RIWAYAT TRANSAKSI PENJUALAN -->
        @elseif($menu == 'riwayat')
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Riwayat Transaksi Penjualan</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Menghapus data di bawah ini akan memicu trigger pengembalian stok otomatis.</p>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Trx</th>
                                    <th>Waktu Transaksi</th>
                                    <th>Subtotal</th>
                                    <th>Margin</th>
                                    <th>PPN (10%)</th>
                                    <th>Total Akhir</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayat_penjualan as $trx)
                                @php
                                    $persen   = $trx->margin_persen ?? 0;
                                    $dasar    = ($trx->subtotal ?? 0) > 0 ? $trx->subtotal : ($trx->total ?? 0);
                                    $marginRp = $dasar * ($persen / 100);
                                @endphp
                                <tr>
                                    <td>{{ $trx->id_penjualan ?? $trx->ID_Transaksi ?? $trx->id_transaksi ?? '-' }}</td>
                                    <td>{{ $trx->waktu ?? $trx->Waktu_Transaksi ?? $trx->created_at ?? '-' }}</td>
                                    <td>Rp {{ number_format($trx->subtotal ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-success fw-semibold">
                                        Rp {{ number_format($marginRp, 0, ',', '.') }}
                                        <small class="text-muted">({{ (float)$persen }}%)</small>
                                    </td>
                                    <td>Rp {{ number_format($trx->ppn ?? 0, 0, ',', '.') }}</td>
                                    <td class="fw-bold">Rp {{ number_format($trx->total ?? 0, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="/laporan/hapus/{{ $trx->id_penjualan ?? $trx->ID_Transaksi ?? $trx->id_transaksi }}" 
                                           class="btn btn-outline-danger btn-sm fw-bold px-3" 
                                           onclick="return confirm('Yakin ingin membatalkan transaksi ini? Stok akan kembali.')">
                                           Hapus
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection