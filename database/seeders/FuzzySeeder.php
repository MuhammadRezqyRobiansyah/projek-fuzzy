<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FuzzySeeder extends Seeder
{
    public function run(): void
    {
        // Variabel Penjualan
        \App\Models\FuzzyVariable::create(['nama_variabel' => 'Penjualan', 'himpunan' => 'Turun', 'batas_bawah' => 10, 'batas_atas' => 100]);
        \App\Models\FuzzyVariable::create(['nama_variabel' => 'Penjualan', 'himpunan' => 'Naik', 'batas_bawah' => 10, 'batas_atas' => 100]);

        // Variabel Stok
        \App\Models\FuzzyVariable::create(['nama_variabel' => 'Stok', 'himpunan' => 'Sedikit', 'batas_bawah' => 5, 'batas_atas' => 50]);
        \App\Models\FuzzyVariable::create(['nama_variabel' => 'Stok', 'himpunan' => 'Banyak', 'batas_bawah' => 5, 'batas_atas' => 50]);

        // Variabel Pengadaan
        \App\Models\FuzzyVariable::create(['nama_variabel' => 'Pengadaan', 'himpunan' => 'Berkurang', 'batas_bawah' => 10, 'batas_atas' => 100]);
        \App\Models\FuzzyVariable::create(['nama_variabel' => 'Pengadaan', 'himpunan' => 'Bertambah', 'batas_bawah' => 10, 'batas_atas' => 100]);

        // Rules
        \App\Models\FuzzyRule::create(['penjualan' => 'Turun', 'stok' => 'Banyak', 'pengadaan' => 'Berkurang']);
        \App\Models\FuzzyRule::create(['penjualan' => 'Turun', 'stok' => 'Sedikit', 'pengadaan' => 'Berkurang']);
        \App\Models\FuzzyRule::create(['penjualan' => 'Naik', 'stok' => 'Banyak', 'pengadaan' => 'Bertambah']);
        \App\Models\FuzzyRule::create(['penjualan' => 'Naik', 'stok' => 'Sedikit', 'pengadaan' => 'Bertambah']);

        // Dummy Data Barang (8 products with full details)
        $b1 = \App\Models\Barang::create(['kode_barang' => 'BRG001', 'nama_barang' => 'Minyak Goreng 1L', 'kategori' => 'Minyak & Lemak', 'harga' => 18000, 'satuan' => 'botol', 'stok_sekarang' => 8, 'gambar' => 'barang/minyak_goreng.png']);
        $b2 = \App\Models\Barang::create(['kode_barang' => 'BRG002', 'nama_barang' => 'Gula Pasir 1Kg', 'kategori' => 'Bumbu Dapur', 'harga' => 14500, 'satuan' => 'kg', 'stok_sekarang' => 45, 'gambar' => 'barang/gula_pasir.png']);
        $b3 = \App\Models\Barang::create(['kode_barang' => 'BRG003', 'nama_barang' => 'Indomie Goreng', 'kategori' => 'Mie Instan', 'harga' => 3500, 'satuan' => 'pcs', 'stok_sekarang' => 80, 'gambar' => 'barang/indomie_goreng.png']);
        $b4 = \App\Models\Barang::create(['kode_barang' => 'BRG004', 'nama_barang' => 'Beras Premium 5Kg', 'kategori' => 'Bahan Pokok', 'harga' => 65000, 'satuan' => 'karung', 'stok_sekarang' => 5, 'gambar' => 'barang/beras_premium.png']);
        $b5 = \App\Models\Barang::create(['kode_barang' => 'BRG005', 'nama_barang' => 'Kopi Kapal Api', 'kategori' => 'Minuman', 'harga' => 2500, 'satuan' => 'sachet', 'stok_sekarang' => 120, 'gambar' => 'barang/kopi_kapal_api.png']);
        $b6 = \App\Models\Barang::create(['kode_barang' => 'BRG006', 'nama_barang' => 'Sabun Cuci Piring', 'kategori' => 'Kebersihan', 'harga' => 8500, 'satuan' => 'botol', 'stok_sekarang' => 3, 'gambar' => 'barang/sabun_cuci_piring.png']);
        $b7 = \App\Models\Barang::create(['kode_barang' => 'BRG007', 'nama_barang' => 'Teh Celup Sariwangi', 'kategori' => 'Minuman', 'harga' => 5000, 'satuan' => 'box', 'stok_sekarang' => 35, 'gambar' => 'barang/teh_celup.png']);
        $b8 = \App\Models\Barang::create(['kode_barang' => 'BRG008', 'nama_barang' => 'Tepung Terigu 1Kg', 'kategori' => 'Bahan Pokok', 'harga' => 12000, 'satuan' => 'kg', 'stok_sekarang' => 22, 'gambar' => 'barang/tepung_terigu.png']);

        // Dummy Data Penjualan (multi-month for chart)
        $months = [now()->subMonths(5), now()->subMonths(4), now()->subMonths(3), now()->subMonths(2), now()->subMonth(), now()];
        
        foreach ($months as $i => $month) {
            $date = $month->format('Y-m-d');
            \App\Models\Penjualan::create(['id_barang' => $b1->id_barang, 'jumlah_terjual' => rand(30, 90), 'periode' => $date]);
            \App\Models\Penjualan::create(['id_barang' => $b2->id_barang, 'jumlah_terjual' => rand(10, 40), 'periode' => $date]);
            \App\Models\Penjualan::create(['id_barang' => $b3->id_barang, 'jumlah_terjual' => rand(50, 120), 'periode' => $date]);
            \App\Models\Penjualan::create(['id_barang' => $b4->id_barang, 'jumlah_terjual' => rand(5, 25), 'periode' => $date]);
            \App\Models\Penjualan::create(['id_barang' => $b5->id_barang, 'jumlah_terjual' => rand(40, 100), 'periode' => $date]);
            \App\Models\Penjualan::create(['id_barang' => $b6->id_barang, 'jumlah_terjual' => rand(10, 30), 'periode' => $date]);
        }
        
        // Dummy User
        \App\Models\User::create([
            'username' => 'admin',
            'nama_lengkap' => 'Administrator Toko',
            'email' => 'admin@tokoku.com',
            'password' => bcrypt('password123')
        ]);
    }
}
