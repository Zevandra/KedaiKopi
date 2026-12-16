@extends('layouts.app')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Penjualan (Mode Kasir)</h3>
        <div class="d-flex gap-2">
            <a href="/laporan?menu=riwayat" class="btn btn-outline-primary btn-sm">Lihat Riwayat Penjualan</a>
            <a href="/laporan?menu=dashboard" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-bold">Form Transaksi Kasir</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="btnTambahBaris">+ Tambah Item</button>
        </div>
        <div class="card-body">
            <form action="/laporan/store" method="POST" id="formKasir">
                @csrf

                <div class="table-responsive mb-3">
                    <table class="table table-bordered align-middle" id="tabelKeranjang">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 45%;">Pilih Produk</th>
                                <th style="width: 15%;">Jumlah</th>
                                <th style="width: 30%;">Subtotal Item</th>
                                <th style="width: 10%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="bodyKeranjang">
                            <tr class="baris-item">
                                <td>
                                    <select name="id_produk[]" class="form-select select-produk" required>
                                        <option value="" data-harga="0">-- Pilih Produk --</option>
                                        @foreach ($produk_list as $p)
                                            <option value="{{ $p->id_produk }}" data-harga="{{ $p->harga_jual }}">
                                                {{ $p->nama_produk }} — Rp {{ number_format($p->harga_jual, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="jumlah[]" class="form-control input-jumlah" value="1" min="1" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control bg-light text-end subtotal-item" value="Rp 0" readonly>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-baris" disabled>Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Info Margin & Rincian Hitungan PPN --}}
                <div class="row justify-content-between align-items-end g-3">
                    <div class="col-md-6">
                        <div class="alert alert-info py-2 small mb-0">
                            <div><strong>Margin Aktif:</strong> {{ $margin_aktif->persen ?? 0 }}% (sudah termasuk di harga jual produk)</div>
                            <div><strong>PPN:</strong> 10% otomatis dihitung dari total subtotal belanja.</div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <table class="table table-sm table-borderless mb-2">
                            <tr>
                                <td class="text-muted">Subtotal</td>
                                <td class="text-end fw-semibold" id="tampilSubtotal">Rp 0</td>
                            </tr>
                            <tr>
                                <td class="text-muted">PPN (10%)</td>
                                <td class="text-end fw-semibold text-danger" id="tampilPpn">Rp 0</td>
                            </tr>
                            <tr class="border-top">
                                <td class="fw-bold fs-5">Total Akhir</td>
                                <td class="text-end fw-bold fs-5 text-primary" id="tampilTotal">Rp 0</td>
                            </tr>
                        </table>

                        <button type="submit" class="btn btn-success w-100 fw-bold">Simpan Transaksi</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function formatRupiah(angka) {
            return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
        }

        function hitungSemua() {
            let subtotalSemua = 0;
            const barisList = document.querySelectorAll('#bodyKeranjang .baris-item');

            barisList.forEach((baris) => {
                const select = baris.querySelector('.select-produk');
                const jumlahInput = baris.querySelector('.input-jumlah');
                const subtotalField = baris.querySelector('.subtotal-item');
                const btnHapus = baris.querySelector('.btn-hapus-baris');

                const harga = parseFloat(select.options[select.selectedIndex]?.getAttribute('data-harga')) || 0;
                const jumlah = parseInt(jumlahInput.value) || 0;
                const subtotalItem = harga * jumlah;

                subtotalField.value = formatRupiah(subtotalItem);
                subtotalSemua += subtotalItem;

                btnHapus.disabled = (barisList.length === 1);
            });

            const ppn = subtotalSemua * 0.10;
            const totalAkhir = subtotalSemua + ppn;

            document.getElementById('tampilSubtotal').textContent = formatRupiah(subtotalSemua);
            document.getElementById('tampilPpn').textContent = formatRupiah(ppn);
            document.getElementById('tampilTotal').textContent = formatRupiah(totalAkhir);
        }

        document.getElementById('btnTambahBaris').addEventListener('click', function () {
            const tbody = document.getElementById('bodyKeranjang');
            const barisBaru = tbody.querySelector('.baris-item').cloneNode(true);

            barisBaru.querySelector('.select-produk').value = '';
            barisBaru.querySelector('.input-jumlah').value = 1;
            barisBaru.querySelector('.subtotal-item').value = 'Rp 0';

            tbody.appendChild(barisBaru);
            hitungSemua();
        });

        document.getElementById('bodyKeranjang').addEventListener('change', function (e) {
            if (e.target.classList.contains('select-produk') || e.target.classList.contains('input-jumlah')) {
                hitungSemua();
            }
        });

        document.getElementById('bodyKeranjang').addEventListener('input', function (e) {
            if (e.target.classList.contains('input-jumlah')) {
                hitungSemua();
            }
        });

        document.getElementById('bodyKeranjang').addEventListener('click', function (e) {
            if (e.target.classList.contains('btn-hapus-baris')) {
                const barisList = document.querySelectorAll('#bodyKeranjang .baris-item');
                if (barisList.length > 1) {
                    e.target.closest('.baris-item').remove();
                    hitungSemua();
                }
            }
        });

        hitungSemua();
    </script>
@endsection