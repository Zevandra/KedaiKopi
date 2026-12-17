<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class laporan_controller extends Controller
{
    public function index(Request $request)
    {
        $stok_gudang = DB::table('v_stok_gudang')->get();

        $peringatan_stok = DB::table('v_peringatan_stok')->get();

        $riwayat_penjualan = DB::table('penjualan')->orderByDesc('id_penjualan')->get();

        $laporan_penjualan = DB::table('v_laporan_penjualan')
            ->orderByDesc('ID_Transaksi')
            ->get();

        $menu = $request->query('menu', 'dashboard');
        $marginAktif = DB::table('margin_penjualan')
            ->whereIn('status', ['aktif', 'Aktif', 1, '1'])
            ->value('persen') ?? 0;

        return view('laporan.index', compact(
            'stok_gudang',
            'peringatan_stok',
            'riwayat_penjualan',
            'laporan_penjualan',
            'menu',
            'marginAktif'
        ));
    }

    public function store(Request $request)
    {
        if (!$request->id_produk || count($request->id_produk) == 0) {
            return redirect()->back()->with('error', 'Keranjang belanja tidak boleh kosong!');
        }

        $no_nota = 'TRX-' . time();
        $subtotal_semua = 0;

        $marginAktif = DB::table('margin_penjualan')
            ->whereIn('status', ['aktif', 'Aktif', 1, '1'])
            ->value('persen') ?? 0;

        $id_penjualan = DB::table('penjualan')->insertGetId([
            'no_nota'       => $no_nota,
            'waktu'         => now(),
            'id_pegawai'    => 1,
            'metode_bayar'  => 'tunai',
            'subtotal'      => 0,
            'ppn'           => 0,
            'total'         => 0,
            'margin_persen' => $marginAktif,
        ]);

        for ($i = 0; $i < count($request->id_produk); $i++) {
            $id_produk = $request->id_produk[$i];
            $jumlah = $request->jumlah[$i];

            $produk = DB::table('produk')->where('id_produk', $id_produk)->first();
            $subtotal_item = $produk->harga_jual * $jumlah;
            $subtotal_semua += $subtotal_item;

            DB::table('detail_penjualan')->insert([
                'id_penjualan' => $id_penjualan,
                'id_produk'    => $id_produk,
                'id_gudang'    => 1,
                'harga_jual'   => $produk->harga_jual,
                'jumlah'       => $jumlah,
            ]);
        }

        // Hitung PPN 10% dan Total Akhir
        $ppn = $subtotal_semua * 0.10;
        $total_akhir = $subtotal_semua + $ppn;

        DB::table('penjualan')->where('id_penjualan', $id_penjualan)->update([
            'subtotal' => $subtotal_semua,
            'ppn'      => $ppn,
            'total'    => $total_akhir,
        ]);

        return redirect('/laporan?menu=riwayat')->with('success', 'Transaksi berhasil (termasuk PPN 10%)! Cek pengurangan stoknya.');
    }

    public function hapus($id)
    {
        DB::table('detail_penjualan')->where('id_penjualan', $id)->delete();

        DB::table('penjualan')->where('id_penjualan', $id)->delete();

        return redirect('/laporan?menu=riwayat')->with('success', 'Transaksi dibatalkan! Stok barang telah kembali otomatis.');
    }

    public function hapusBarang($id)
    {
        DB::table('produk')->where('ID_Produk', $id)->delete();

        return redirect('/laporan?menu=barang')->with('success', 'Barang berhasil dihapus dari gudang!');
    }

    public function update(Request $request)
    {
        DB::statement('CALL sp_update_harga_jual(?, ?)', [
            $request->id_produk,
            $request->harga_baru,
        ]);

        return redirect('/laporan')->with('success', 'Harga produk berhasil di-update!');
    }
}<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class laporan_controller extends Controller
{
    public function index(Request $request)
    {
        $stok_gudang = DB::table('v_stok_gudang')->get();

        $peringatan_stok = DB::table('v_peringatan_stok')->get();

        $riwayat_penjualan = DB::table('penjualan')->orderByDesc('id_penjualan')->get();

        $laporan_penjualan = DB::table('v_laporan_penjualan')
            ->orderByDesc('ID_Transaksi')
            ->get();

        $menu = $request->query('menu', 'dashboard');
        $marginAktif = DB::table('margin_penjualan')
            ->whereIn('status', ['aktif', 'Aktif', 1, '1'])
            ->value('persen') ?? 0;

        return view('laporan.index', compact(
            'stok_gudang',
            'peringatan_stok',
            'riwayat_penjualan',
            'laporan_penjualan',
            'menu',
            'marginAktif'
        ));
    }

    public function store(Request $request)
    {
        if (!$request->id_produk || count($request->id_produk) == 0) {
            return redirect()->back()->with('error', 'Keranjang belanja tidak boleh kosong!');
        }

        $no_nota = 'TRX-' . time();
        $subtotal_semua = 0;

        $marginAktif = DB::table('margin_penjualan')
            ->whereIn('status', ['aktif', 'Aktif', 1, '1'])
            ->value('persen') ?? 0;

        $id_penjualan = DB::table('penjualan')->insertGetId([
            'no_nota'       => $no_nota,
            'waktu'         => now(),
            'id_pegawai'    => 1,
            'metode_bayar'  => 'tunai',
            'subtotal'      => 0,
            'ppn'           => 0,
            'total'         => 0,
            'margin_persen' => $marginAktif,
        ]);

        for ($i = 0; $i < count($request->id_produk); $i++) {
            $id_produk = $request->id_produk[$i];
            $jumlah = $request->jumlah[$i];

            $produk = DB::table('produk')->where('id_produk', $id_produk)->first();
            $subtotal_item = $produk->harga_jual * $jumlah;
            $subtotal_semua += $subtotal_item;

            DB::table('detail_penjualan')->insert([
                'id_penjualan' => $id_penjualan,
                'id_produk'    => $id_produk,
                'id_gudang'    => 1,
                'harga_jual'   => $produk->harga_jual,
                'jumlah'       => $jumlah,
            ]);
        }

        // Hitung PPN 10% dan Total Akhir
        $ppn = $subtotal_semua * 0.10;
        $total_akhir = $subtotal_semua + $ppn;

        DB::table('penjualan')->where('id_penjualan', $id_penjualan)->update([
            'subtotal' => $subtotal_semua,
            'ppn'      => $ppn,
            'total'    => $total_akhir,
        ]);

        return redirect('/laporan?menu=riwayat')->with('success', 'Transaksi berhasil (termasuk PPN 10%)! Cek pengurangan stoknya.');
    }

    public function hapus($id)
    {
        DB::table('detail_penjualan')->where('id_penjualan', $id)->delete();

        DB::table('penjualan')->where('id_penjualan', $id)->delete();

        return redirect('/laporan?menu=riwayat')->with('success', 'Transaksi dibatalkan! Stok barang telah kembali otomatis.');
    }

    public function hapusBarang($id)
    {
        DB::table('produk')->where('ID_Produk', $id)->delete();

        return redirect('/laporan?menu=barang')->with('success', 'Barang berhasil dihapus dari gudang!');
    }

    public function update(Request $request)
    {
        DB::statement('CALL sp_update_harga_jual(?, ?)', [
            $request->id_produk,
            $request->harga_baru,
        ]);

        return redirect('/laporan')->with('success', 'Harga produk berhasil di-update!');
    }
}