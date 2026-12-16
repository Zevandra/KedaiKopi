<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;
    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'id_kategori',
        'harga_beli_produk',
        'harga_jual_produk',
        'stok_minimum_produk',
    ];
}
