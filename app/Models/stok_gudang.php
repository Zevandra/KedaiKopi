<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stok_gudang extends Model
{
    protected $table = 'stok_gudang';
    protected $primaryKey = 'id_gudang';
    public $timestamps = false;
    protected $fillable = ['id_produk', 'jumlah'];
}
