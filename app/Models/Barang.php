<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $primaryKey = 'id_barang';
    protected $fillable = ['kode_barang', 'nama_barang', 'kategori', 'harga', 'satuan', 'stok_sekarang', 'gambar'];

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_barang', 'id_barang');
    }

    public function hasilFuzzies()
    {
        return $this->hasMany(HasilFuzzy::class, 'id_barang', 'id_barang');
    }
}
