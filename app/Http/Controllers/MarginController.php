<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginController extends Controller
{
    public function index()
    {
        $margins = DB::table('margin_penjualan')
            ->orderByDesc('id_margin')
            ->get();

        return view('margin.index', compact('margins'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
        ]);

        // Memanggil Stored Procedure agar margin lama otomatis nonaktif
        DB::statement('CALL sp_tambah_margin(?)', [$request->persen]);

        return redirect()->route('margin.index')->with('success', 'Margin baru berhasil ditambahkan dan langsung diaktifkan!');
    }

    public function aktifkan($id)
    {
        DB::table('margin_penjualan')->update(['status' => 'nonaktif']);
        DB::table('margin_penjualan')->where('id_margin', $id)->update(['status' => 'aktif']);

        return redirect()->route('margin.index')->with('success', 'Margin aktif berhasil diganti.');
    }
}