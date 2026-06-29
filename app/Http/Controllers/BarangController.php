<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('barang.index', compact('barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'kategori' => 'nullable|string|max:50',
            'harga' => 'nullable|integer|min:0',
            'satuan' => 'nullable|string|max:20',
            'stok_sekarang' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        Barang::create($validated);
        return redirect()->back()->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $validated = $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $id . ',id_barang',
            'nama_barang' => 'required',
            'kategori' => 'nullable|string|max:50',
            'harga' => 'nullable|integer|min:0',
            'satuan' => 'nullable|string|max:20',
            'stok_sekarang' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($barang->gambar && \Storage::disk('public')->exists($barang->gambar)) {
                \Storage::disk('public')->delete($barang->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('barang', 'public');
        }

        $barang->update($validated);
        return redirect()->back()->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        // Cek apakah barang memiliki data penjualan terkait
        $jumlahPenjualan = $barang->penjualans()->count();
        $jumlahAnalisis = $barang->hasilFuzzies()->count();

        if ($jumlahPenjualan > 0 || $jumlahAnalisis > 0) {
            $pesan = "Tidak dapat menghapus '{$barang->nama_barang}' karena memiliki ";
            $detail = [];
            if ($jumlahPenjualan > 0) $detail[] = "{$jumlahPenjualan} data penjualan";
            if ($jumlahAnalisis > 0) $detail[] = "{$jumlahAnalisis} data analisis fuzzy";
            $pesan .= implode(' dan ', $detail) . ' terkait. Hapus data tersebut terlebih dahulu.';

            return redirect()->back()->with('error', $pesan);
        }

        if ($barang->gambar && \Storage::disk('public')->exists($barang->gambar)) {
            \Storage::disk('public')->delete($barang->gambar);
        }
        $barang->delete();
        return redirect()->back()->with('success', 'Barang berhasil dihapus!');
    }
}
