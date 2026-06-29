<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FuzzyController extends Controller
{
    public function index()
    {
        $barangs = \App\Models\Barang::all();
        $riwayat = \App\Models\HasilFuzzy::with('barang')->orderBy('tanggal_analisis', 'desc')->get();
        return view('fuzzy.kalkulator', compact('barangs', 'riwayat'));
    }

    public function hitung(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barangs,id_barang'
        ]);

        $barang = \App\Models\Barang::findOrFail($request->id_barang);
        $stokSekarang = $barang->stok_sekarang;

        // Ambil penjualan bulan terakhir sebagai input fuzzy
        $bulanLalu = now()->subMonth();
        $penjualanInput = \App\Models\Penjualan::where('id_barang', $request->id_barang)
                                ->whereMonth('periode', $bulanLalu->month)
                                ->whereYear('periode', $bulanLalu->year)
                                ->sum('jumlah_terjual');

        $tsukamoto = new \App\Services\FuzzyTsukamoto();
        
        try {
            $hasil = $tsukamoto->proses($penjualanInput, $stokSekarang);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        // Simpan Hasil
        \App\Models\HasilFuzzy::create([
            'id_barang' => $barang->id_barang,
            'penjualan_input' => $penjualanInput,
            'stok_input' => $stokSekarang,
            'rekomendasi_beli' => $hasil['rekomendasi']
        ]);

        // Simpan log ke session untuk ditampilkan di view
        session()->flash('fuzzy_log', $hasil['log']);
        session()->flash('fuzzy_rekomendasi', $hasil['rekomendasi']);

        return redirect()->back()->with('success', 'Perhitungan Fuzzy berhasil!');
    }
}
