<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilFuzzy extends Model
{
    protected $primaryKey = 'id_hasil';
    protected $fillable = ['id_barang', 'penjualan_input', 'stok_input', 'rekomendasi_beli', 'tanggal_analisis'];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
