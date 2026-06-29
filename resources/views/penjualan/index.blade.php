@extends('layouts.app')
@section('header_title', 'Penjualan')
@section('content')

<div x-data="{ openModal: false }">
    <div class="dark-card overflow-hidden">
        <div class="px-6 py-4 border-b border-white/[0.04] flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-white">Log Transaksi</h2>
                <p class="text-xs text-gray-500 mt-0.5">{{ $penjualans->count() }} data</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('penjualan.exportCsv') }}" class="btn-ghost text-sm !py-2 !px-3">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Ekspor CSV
                </a>
                <a href="{{ route('penjualan.printReport') }}" target="_blank" class="btn-ghost text-sm !py-2 !px-3">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak
                </a>
                <button @click="openModal=true" class="btn-glow text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Catat Penjualan
                </button>
            </div>
        </div>
        <table class="w-full dark-table">
            <thead><tr>
                <th class="py-3 px-6 text-left">Tanggal</th>
                <th class="py-3 px-6 text-left">Produk</th>
                <th class="py-3 px-6 text-center">Jml Terjual</th>
                <th class="py-3 px-6 text-right">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse($penjualans as $p)
                <tr>
                    <td class="py-4 px-6 text-sm text-gray-500 font-medium">{{ \Carbon\Carbon::parse($p->periode)->format('M d, Y') }}</td>
                    <td class="py-4 px-6">
                        <p class="text-sm font-semibold text-white">{{ $p->barang->nama_barang }}</p>
                        <p class="text-[10px] text-violet-400">{{ $p->barang->kode_barang }}</p>
                    </td>
                    <td class="py-4 px-6 text-center">
                        <span class="px-3 py-1 rounded-lg text-sm font-bold bg-violet-500/10 text-violet-400 border border-violet-500/20">{{ $p->jumlah_terjual }}</span>
                    </td>
                    <td class="py-4 px-6 text-right">
                        <form action="{{ route('penjualan.destroy', $p->id_penjualan) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')
                            <button type="submit" class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-500 hover:text-red-400 hover:bg-red-500/10 transition-colors ml-auto"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-12 text-center text-gray-600 text-sm">Belum ada transaksi tercatat</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="openModal=false"></div>
        <div class="relative z-10 w-full max-w-lg dark-card border border-white/[0.08] shadow-2xl" x-transition>
            <div class="p-6 border-b border-white/[0.06] flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Catat Penjualan Baru</h3>
                <button @click="openModal=false" class="text-gray-500 hover:text-gray-300"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <form action="{{ route('penjualan.store') }}" method="POST">@csrf
                <div class="p-6 space-y-4">
                    <div><label class="block text-xs font-medium text-gray-400 mb-1.5">Produk</label>
                        <select name="id_barang" required class="input-dark"><option value="">-- Pilih --</option>
                            @foreach($barangs as $b)<option value="{{ $b->id_barang }}">{{ $b->kode_barang }} - {{ $b->nama_barang }}</option>@endforeach
                        </select>
                    </div>
                    <div><label class="block text-xs font-medium text-gray-400 mb-1.5">Jumlah Terjual</label>
                        <input type="number" name="jumlah_terjual" required min="1" class="input-dark" placeholder="0">
                    </div>
                    <div><label class="block text-xs font-medium text-gray-400 mb-1.5">Tanggal</label>
                        <input type="date" name="periode" required value="{{ date('Y-m-d') }}" class="input-dark">
                    </div>
                </div>
                <div class="p-6 border-t border-white/[0.06] flex justify-end gap-3">
                    <button type="button" @click="openModal=false" class="btn-ghost text-sm">Batal</button>
                    <button type="submit" class="btn-glow text-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
