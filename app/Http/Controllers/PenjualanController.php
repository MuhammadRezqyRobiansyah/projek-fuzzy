<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = \App\Models\Penjualan::with('barang')->orderBy('periode', 'desc')->get();
        $barangs = \App\Models\Barang::all();
        return view('penjualan.index', compact('penjualans', 'barangs'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'id_barang' => 'required|exists:barangs,id_barang',
            'jumlah_terjual' => 'required|integer|min:1',
            'periode' => 'required|date',
        ]);

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $barang = \App\Models\Barang::findOrFail($validated['id_barang']);
            
            if ($barang->stok_sekarang < $validated['jumlah_terjual']) {
                return redirect()->back()->withErrors(['jumlah_terjual' => "Stok {$barang->nama_barang} tidak mencukupi! (Sisa: {$barang->stok_sekarang})"])->withInput();
            }

            // Deduct stock
            $barang->stok_sekarang -= $validated['jumlah_terjual'];
            $barang->save();

            \App\Models\Penjualan::create($validated);

            \Illuminate\Support\Facades\DB::commit();
            return redirect()->back()->with('success', 'Data Penjualan berhasil ditambahkan dan stok barang dikurangi.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan penjualan: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $penjualan = \App\Models\Penjualan::findOrFail($id);
            $barang = \App\Models\Barang::findOrFail($penjualan->id_barang);

            // Restore stock
            $barang->stok_sekarang += $penjualan->jumlah_terjual;
            $barang->save();

            $penjualan->delete();

            \Illuminate\Support\Facades\DB::commit();
            return redirect()->back()->with('success', 'Data Penjualan berhasil dihapus dan stok barang dikembalikan.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus penjualan: ' . $e->getMessage());
        }
    }

    public function exportCsv()
    {
        $penjualans = \App\Models\Penjualan::with('barang')->orderBy('periode', 'desc')->get();
        $filename = "laporan_penjualan_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Tanggal', 'Kode Barang', 'Nama Produk', 'Jumlah Terjual'];

        $callback = function() use($penjualans, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($penjualans as $p) {
                $row = [
                    $p->periode,
                    $p->barang->kode_barang ?? '-',
                    $p->barang->nama_barang ?? '-',
                    $p->jumlah_terjual
                ];
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function printReport()
    {
        $penjualans = \App\Models\Penjualan::with('barang')->orderBy('periode', 'desc')->get();
        return view('penjualan.print', compact('penjualans'));
    }
}
