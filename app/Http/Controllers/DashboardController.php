<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\HasilFuzzy;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalKategori = Barang::whereNotNull('kategori')->distinct('kategori')->count('kategori');
        $totalNilaiStok = Barang::selectRaw('SUM(stok_sekarang * harga) as total')->value('total') ?? 0;

        $totalPenjualanBulanIni = Penjualan::whereMonth('periode', now()->month)
                                    ->whereYear('periode', now()->year)
                                    ->sum('jumlah_terjual');
        
        $stokKritis = Barang::where('stok_sekarang', '<=', 10)->get();
        
        $totalAnalisis = HasilFuzzy::count();

        // Top 5 barang terlaris bulan ini
        $topBarang = Penjualan::with('barang')
            ->whereMonth('periode', now()->month)
            ->whereYear('periode', now()->year)
            ->selectRaw('id_barang, SUM(jumlah_terjual) as total_jual')
            ->groupBy('id_barang')
            ->orderByDesc('total_jual')
            ->take(5)
            ->get();

        // Penjualan 6 bulan terakhir (untuk mini chart)
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $total = Penjualan::whereMonth('periode', $month->month)
                              ->whereYear('periode', $month->year)
                              ->sum('jumlah_terjual');
            $chartData[] = [
                'bulan' => $month->format('M'),
                'total' => $total
            ];
        }

        return view('dashboard.index', compact(
            'totalBarang', 'totalKategori', 'totalNilaiStok',
            'totalPenjualanBulanIni', 'stokKritis', 'totalAnalisis',
            'topBarang', 'chartData'
        ));
    }
}
