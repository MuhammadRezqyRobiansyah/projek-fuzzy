<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KasirController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('kasir.index', compact('barangs'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id_barang' => 'required|exists:barangs,id_barang',
            'items.*.qty' => 'required|integer|min:1',
            'cash' => 'required|numeric|min:0'
        ]);

        $items = $request->items;
        $cash = $request->cash;
        $total = 0;
        $receiptItems = [];

        // FASE 1: Validasi semua item dan hitung total SEBELUM modifikasi data
        $barangs = [];
        foreach ($items as $item) {
            $barang = Barang::findOrFail($item['id_barang']);

            if ($barang->stok_sekarang < $item['qty']) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok {$barang->nama_barang} tidak mencukupi! (Sisa: {$barang->stok_sekarang})"
                ], 400);
            }

            $subtotal = $barang->harga * $item['qty'];
            $total += $subtotal;
            $barangs[] = $barang;

            $receiptItems[] = [
                'nama_barang' => $barang->nama_barang,
                'qty' => $item['qty'],
                'harga' => $barang->harga,
                'subtotal' => $subtotal
            ];
        }

        // Validasi cash SEBELUM modifikasi apapun
        if ($cash < $total) {
            return response()->json([
                'success' => false,
                'message' => "Uang tunai (Rp " . number_format($cash, 0, ',', '.') . ") kurang dari total tagihan (Rp " . number_format($total, 0, ',', '.') . ")!"
            ], 400);
        }

        // FASE 2: Proses transaksi (semua validasi sudah lolos)
        DB::beginTransaction();

        try {
            foreach ($items as $index => $item) {
                $barang = $barangs[$index];

                // Kurangi stok
                $barang->stok_sekarang -= $item['qty'];
                $barang->save();

                // Catat penjualan
                Penjualan::create([
                    'id_barang' => $barang->id_barang,
                    'jumlah_terjual' => $item['qty'],
                    'periode' => Carbon::today()
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
            ], 500);
        }

        // FASE 3: Render struk (di luar transaksi agar kegagalan cetak tidak rollback)
        $kembalian = $cash - $total;

        $strukData = [
            'tanggal' => now()->format('d/m/Y H:i'),
            'kasir' => auth()->user()->nama_lengkap ?? auth()->user()->username,
            'items' => $receiptItems,
            'total' => $total,
            'cash' => $cash,
            'kembalian' => $kembalian
        ];

        try {
            $strukHtml = view('kasir.struk', compact('strukData'))->render();
        } catch (\Exception $e) {
            $strukHtml = '<p>Transaksi berhasil, tetapi gagal mencetak struk.</p>';
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil!',
            'struk' => $strukHtml
        ]);
    }
}
