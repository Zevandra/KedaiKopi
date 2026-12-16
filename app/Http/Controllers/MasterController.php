<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{
    public function show($tabel)
    {
        $daftarMaster = [
            'pemasok'       => 'Data Pemasok (Vendor)',
            'pegawai'       => 'Data Pegawai (User)',
            'pelanggan'     => 'Data Pelanggan',
            'gudang'        => 'Data Gudang',
            'kategori'      => 'Data Kategori Produk',
            'satuan_barang' => 'Data Satuan Barang',
            'mutasi_stok'   => 'Kartu Stok (Riwayat Mutasi)',
        ];

        if (!array_key_exists($tabel, $daftarMaster)) {
            abort(404);
        }

        $judul = $daftarMaster[$tabel];
        $rows  = DB::table($tabel)->get();
        $kolom = $rows->isNotEmpty() ? array_keys((array) $rows->first()) : [];

        return view('master.index', compact('judul', 'rows', 'kolom'));
    }
}