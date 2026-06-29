@extends('layouts.app')
@section('header_title', 'Engine Settings')
@section('content')

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Variables -->
    <div class="dark-card overflow-hidden">
        <div class="px-6 py-4 border-b border-white/[0.04]">
            <h2 class="text-sm font-bold text-white">Batas Keanggotaan</h2>
            <p class="text-xs text-gray-500 mt-0.5">Konfigurasikan parameter kurva untuk himpunan fuzzy</p>
        </div>
        <div class="p-6 space-y-6">
            @foreach(['Penjualan', 'Stok', 'Pengadaan'] as $nama_var)
            <div class="p-4 rounded-xl bg-white/[0.02] border border-white/[0.06]">
                <h3 class="text-xs font-bold text-violet-400 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-violet-500"></span>{{ $nama_var }}
                </h3>
                <div class="space-y-2">
                    @foreach($variables->where('nama_variabel', $nama_var) as $v)
                    <form action="{{ route('setting.updateVariable', $v->id) }}" method="POST" class="flex items-center gap-3 p-3 rounded-lg bg-white/[0.02] border border-white/[0.04] hover:border-violet-500/20 transition-colors">
                        @csrf @method('PUT')
                        <span class="w-20 text-xs font-semibold text-gray-400">{{ $v->himpunan }}</span>
                        <div class="flex items-center gap-1 flex-1">
                            <span class="text-[10px] text-gray-600">Min</span>
                            <input type="number" name="batas_bawah" value="{{ $v->batas_bawah }}" required class="input-dark !py-1 !px-2 text-xs flex-1">
                        </div>
                        <div class="flex items-center gap-1 flex-1">
                            <span class="text-[10px] text-gray-600">Maks</span>
                            <input type="number" name="batas_atas" value="{{ $v->batas_atas }}" required class="input-dark !py-1 !px-2 text-xs flex-1">
                        </div>
                        <button type="submit" class="btn-ghost !py-1 !px-2.5 text-[10px]">Simpan</button>
                    </form>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Rules -->
    <div class="dark-card overflow-hidden h-max">
        <div class="px-6 py-4 border-b border-white/[0.04]">
            <h2 class="text-sm font-bold text-white">Basis Aturan</h2>
            <p class="text-xs text-gray-500 mt-0.5">Konfigurasikan aturan logika JIKA-MAKA</p>
        </div>
        <div class="p-6 space-y-3">
            @foreach($rules as $r)
            <form action="{{ route('setting.updateRule', $r->id) }}" method="POST" class="p-4 rounded-xl bg-white/[0.02] border border-white/[0.06] hover:border-violet-500/20 transition-colors">
                @csrf @method('PUT')
                <div class="text-xs text-gray-400 flex flex-wrap items-center gap-1.5 mb-3">
                    <span class="px-1.5 py-0.5 rounded bg-violet-500/20 text-violet-400 font-bold">JIKA</span>
                    <span>Penjualan</span><span class="px-1.5 py-0.5 rounded bg-blue-500/10 text-blue-400 font-bold text-[10px]">{{ $r->penjualan }}</span>
                    <span class="px-1.5 py-0.5 rounded bg-violet-500/20 text-violet-400 font-bold">DAN</span>
                    <span>Stok</span><span class="px-1.5 py-0.5 rounded bg-orange-500/10 text-orange-400 font-bold text-[10px]">{{ $r->stok }}</span>
                    <span class="px-1.5 py-0.5 rounded bg-violet-500/20 text-violet-400 font-bold">MAKA</span>
                </div>
                <div class="flex items-center gap-2">
                    <select name="pengadaan" class="input-dark flex-1 text-xs font-semibold">
                        <option value="Berkurang" {{ $r->pengadaan == 'Berkurang' ? 'selected' : '' }}>Pengadaan Berkurang</option>
                        <option value="Bertambah" {{ $r->pengadaan == 'Bertambah' ? 'selected' : '' }}>Pengadaan Bertambah</option>
                    </select>
                    <button type="submit" class="btn-glow !py-1.5 !px-3 text-xs">Simpan</button>
                </div>
            </form>
            @endforeach

            <div class="mt-4 p-4 rounded-xl bg-violet-500/5 border border-violet-500/10 flex items-start gap-3">
                <svg class="w-4 h-4 text-violet-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-[10px] text-violet-300/70 leading-relaxed">Perubahan akan langsung berlaku pada perhitungan berikutnya. Konsultasikan dengan ahli domain sebelum memodifikasi parameter inti.</p>
            </div>
        </div>
    </div>
</div>

@endsection
