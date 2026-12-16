<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        // Daftar pengadaan yang masih punya sisa barang belum datang
        $antrean = DB::select("SELECT * FROM v_antrean_penerimaan WHERE status = 'dipesan' AND sisa_belum_datang > 0 ORDER BY tanggal_pesan DESC");

        // Riwayat penerimaan yang sudah dicatat
        $riwayat = DB::table('penerimaan as pn')
            ->join('detail_penerimaan as dpn', 'pn.id_penerimaan', '=', 'dpn.id_penerimaan')
            ->join('pembelian as pb', 'pn.id_pembelian', '=', 'pb.id_pembelian')
            ->join('produk as pr', 'dpn.id_produk', '=', 'pr.id_produk')
            ->join('gudang as gd', 'dpn.id_gudang', '=', 'gd.id_gudang')
            ->join('pegawai as pg', 'pn.id_pegawai', '=', 'pg.id_pegawai')
            ->select(
                'pn.no_penerimaan',
                'pn.tanggal_terima',
                'pb.no_faktur',
                'pb.status',
                'pr.nama_produk',
                'gd.nama_gudang',
                'dpn.jumlah_terima',
                'pg.nama_lengkap as nama_pegawai',
                'pn.keterangan'
            )
            ->orderBy('pn.id_penerimaan', 'desc')
            ->get();

        $pegawai = DB::table('pegawai')->get();

        return view('penerimaan.index', compact('antrean', 'riwayat', 'pegawai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pembelian'   => 'required|integer',
            'id_produk'      => 'required|integer',
            'id_gudang'      => 'required|integer',
            'id_pegawai'     => 'required|integer',
            'tanggal_terima' => 'required|date',
            'jumlah_terima'  => 'required|integer|min:1',
            'sisa_maksimal'  => 'required|integer',
            'keterangan'     => 'nullable|string|max:150',
        ]);

        // Cegah penerimaan melebihi sisa pesanan
        if ($request->jumlah_terima > $request->sisa_maksimal) {
            return back()->withErrors(['jumlah_terima' => 'Jumlah diterima tidak boleh melebihi sisa pesanan (' . $request->sisa_maksimal . ').']);
        }

        // 1. Simpan header penerimaan
        $idPenerimaan = DB::table('penerimaan')->insertGetId([
            'no_penerimaan'  => 'TRM-' . date('Ymd-His'),
            'id_pembelian'   => $request->id_pembelian,
            'tanggal_terima' => $request->tanggal_terima,
            'id_pegawai'     => $request->id_pegawai,
            'keterangan'     => $request->keterangan,
        ]);

        // 2. Simpan detail penerimaan (otomatis memicu trg_tambah_stok_penerimaan)
        DB::table('detail_penerimaan')->insert([
            'id_penerimaan' => $idPenerimaan,
            'id_produk'     => $request->id_produk,
            'id_gudang'     => $request->id_gudang,
            'jumlah_terima' => $request->jumlah_terima,
            'harga_beli'    => $request->harga_beli ?? 0,
        ]);

        return redirect()->route('penerimaan.index')->with('success', 'Penerimaan berhasil dicatat dan stok gudang otomatis bertambah.');
    }
}