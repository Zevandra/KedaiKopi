<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaan = DB::select('SELECT * FROM v_laporan_pengadaan ORDER BY tanggal DESC, id_pembelian DESC');

        // Hitung jumlah yang sudah diterima per faktur & produk
        $diterima = DB::table('detail_penerimaan as dp')
            ->join('penerimaan as p', 'dp.id_penerimaan', '=', 'p.id_penerimaan')
            ->join('produk as pr', 'dp.id_produk', '=', 'pr.id_produk')
            ->select('p.id_pembelian', 'pr.nama_produk', DB::raw('SUM(dp.jumlah_terima) as total_terima'))
            ->groupBy('p.id_pembelian', 'pr.nama_produk')
            ->get()
            ->keyBy(fn($row) => $row->id_pembelian . '-' . $row->nama_produk);

        foreach ($pengadaan as $row) {
            $key = ($row->id_pembelian ?? 0) . '-' . ($row->nama_produk ?? '');
            $sudah = isset($diterima[$key]) ? (int) $diterima[$key]->total_terima : 0;
            $pesan = (int) ($row->jumlah ?? 0);

            $row->sudah_diterima = $sudah;
            $row->sisa_belum_datang = max(0, $pesan - $sudah);
        }

        $pemasok = DB::table('pemasok')->where('aktif', 1)->get();
        $pegawai = DB::table('pegawai')->get();
        $produk  = DB::table('produk')->where('aktif', 1)->get();
        $gudang  = DB::table('gudang')->get();

        return view('pengadaan.index', compact('pengadaan', 'pemasok', 'pegawai', 'produk', 'gudang'));
    }

    public function destroy($id)
    {
        $pembelian = DB::table('pembelian')->where('id_pembelian', $id)->first();
        if (!$pembelian) {
            return redirect()->route('pengadaan.index');
        }

        // 1. Cek apakah pengadaan ini sudah punya riwayat retur
        $adaRetur = DB::table('detail_retur_pembelian as drp')
            ->join('detail_pembelian as dp', 'drp.id_detail_pembelian', '=', 'dp.id_detail_pembelian')
            ->where('dp.id_pembelian', $id)
            ->exists();

        if ($adaRetur) {
            return redirect()->route('pengadaan.index')
                ->withErrors(['hapus' => 'Pengadaan ' . $pembelian->no_faktur . ' tidak bisa dihapus karena sudah memiliki riwayat retur.']);
        }

        // 2. Kembalikan stok HANYA sejumlah yang sudah dicicil diterima di detail_penerimaan
        $penerimaanDetails = DB::table('detail_penerimaan as dpn')
            ->join('penerimaan as pn', 'dpn.id_penerimaan', '=', 'pn.id_penerimaan')
            ->where('pn.id_pembelian', $id)
            ->select('dpn.id_gudang', 'dpn.id_produk', 'dpn.jumlah_terima', 'pn.no_penerimaan')
            ->get();

        foreach ($penerimaanDetails as $item) {
            DB::table('stok_gudang')
                ->where('id_gudang', $item->id_gudang)
                ->where('id_produk', $item->id_produk)
                ->decrement('jumlah', $item->jumlah_terima);

            DB::table('mutasi_stok')
                ->where('referensi', $item->no_penerimaan)
                ->delete();
        }

        // 3. Hapus mutasi lama (jika ada) dan data pembelian
        DB::table('mutasi_stok')->where('referensi', $pembelian->no_faktur)->delete();
        DB::table('pembelian')->where('id_pembelian', $id)->delete();

        return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_faktur'  => 'required|unique:pembelian,no_faktur|max:20',
            'tanggal'    => 'required|date',
            'id_pemasok' => 'required|integer',
            'id_pegawai' => 'required|integer',
            'id_produk'  => 'required|integer',
            'id_gudang'  => 'required|integer',
            'jumlah'     => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
        ]);

        DB::statement('CALL sp_tambah_pengadaan(?, ?, ?, ?, ?, ?, ?, ?)', [
            $request->no_faktur,
            $request->tanggal,
            $request->id_pemasok,
            $request->id_pegawai,
            $request->id_produk,
            $request->id_gudang,
            $request->jumlah,
            $request->harga_beli,
        ]);

        return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil dicatat (status: dipesan). Silakan catat kedatangan barang di menu Penerimaan.');
    }
}