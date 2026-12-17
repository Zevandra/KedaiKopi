<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('status', 'semua');

        $query = DB::table('produk');

        if ($filter === 'aktif') {
            $query->where('status', 'aktif');
        } elseif ($filter === 'nonaktif') {
            $query->where('status', 'nonaktif');
        }

        $kolomDasarMargin = Schema::hasColumn('produk', 'harga_beli')
            ? 'COALESCE(harga_beli, harga_jual, 0)'
            : 'COALESCE(harga_jual, 0)';

        $query->select('*')
            ->selectRaw("fn_hitung_harga_margin({$kolomDasarMargin}) AS harga_rekomendasi_margin");

        $produk         = $query->orderByDesc('id_produk')->get();
        $kategori       = DB::table('kategori')->get();
        $satuan         = DB::table('satuan_barang')->get();
        $kategori_harga = DB::table('v_kategori_harga')->get();

        return view('produk.index', compact(
            'produk',
            'filter',
            'kategori',
            'satuan',
            'kategori_harga'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk'  => 'required|string|max:100',
            'harga_jual'   => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'status'       => 'required|in:aktif,nonaktif',
        ]);

        $data = [
            'kode_produk'  => 'PRD-' . date('His'),
            'nama_produk'  => $request->nama_produk,
            'harga_jual'   => $request->harga_jual,
            'stok_minimum' => $request->stok_minimum,
            'status'       => $request->status,
        ];

        // Otomatis isi kolom relasi jika ada di tabel produk
        if (Schema::hasColumn('produk', 'id_kategori') && $request->filled('id_kategori')) {
            $data['id_kategori'] = $request->id_kategori;
        }
        if (Schema::hasColumn('produk', 'id_satuan') && $request->filled('id_satuan')) {
            $data['id_satuan'] = $request->id_satuan;
        } elseif (Schema::hasColumn('produk', 'id_satuan_barang') && $request->filled('id_satuan')) {
            $data['id_satuan_barang'] = $request->id_satuan;
        }

        $idProduk = DB::table('produk')->insertGetId($data);

        // Inisialisasi stok awal 0 di Gudang 1 agar langsung terbaca di v_stok_gudang
        if (Schema::hasTable('stok_gudang')) {
            $gudangPertama = DB::table('gudang')->first();
            if ($gudangPertama) {
                DB::table('stok_gudang')->insert([
                    'id_produk' => $idProduk,
                    'id_gudang' => $gudangPertama->id_gudang,
                    'jumlah'    => 0,
                ]);
            }
        }

        return redirect()->route('produk.index')->with('success', 'Barang baru berhasil ditambahkan!');
    }

    public function toggleStatus($id)
    {
        $item = DB::table('produk')->where('id_produk', $id)->first();
        if ($item) {
            $statusBaru = ($item->status === 'aktif') ? 'nonaktif' : 'aktif';
            DB::table('produk')->where('id_produk', $id)->update(['status' => $statusBaru]);
        }

        return redirect()->back()->with('success', 'Status barang berhasil diperbarui.');
    }
}