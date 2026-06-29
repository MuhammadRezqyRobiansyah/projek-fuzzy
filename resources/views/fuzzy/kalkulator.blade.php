@extends('layouts.app')
@section('header_title', 'Tsukamoto Engine')
@section('content')

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Input Panel -->
    <div class="lg:col-span-4 space-y-6">
        <div class="dark-card p-6">
            <h2 class="text-sm font-bold text-white mb-5 flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-600 to-blue-600 flex items-center justify-center shadow-lg shadow-violet-600/20">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                Analisis Target
            </h2>
            <form action="{{ route('fuzzy.hitung') }}" method="POST">@csrf
                <div class="mb-5">
                    <label class="block text-xs font-medium text-gray-400 mb-2">Pilih Produk</label>
                    <select name="id_barang" required class="input-dark">
                        <option value="">-- Pilih --</option>
                        @foreach($barangs as $b)
                        <option value="{{ $b->id_barang }}">{{ $b->kode_barang }} - {{ $b->nama_barang }} (Stok: {{ $b->stok_sekarang }})</option>
                        @endforeach
                    </select>
                    <div class="mt-3 p-3 rounded-xl bg-white/[0.02] border border-white/[0.04] text-xs text-gray-500 flex items-start gap-2">
                        <svg class="w-4 h-4 text-violet-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p>Sistem akan otomatis mengambil data penjualan 30 hari terakhir dan stok fisik saat ini dari database.</p>
                    </div>
                </div>
                <button type="submit" class="btn-glow w-full py-3 text-sm">Jalankan Analisis</button>
            </form>
        </div>

        @if(session('fuzzy_rekomendasi'))
        <div class="kinetic-card overflow-hidden relative">
            <div class="absolute inset-0 bg-gradient-to-br from-violet-600/10 to-blue-600/5"></div>
            <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-violet-500/10 blur-2xl animate-pulse"></div>
            <div class="p-8 text-center relative z-10">
                <p class="text-[10px] font-bold text-violet-400 uppercase tracking-[0.2em] mb-3">Rekomendasi Akhir</p>
                <div class="flex items-baseline justify-center gap-2">
                    <span class="text-6xl font-black text-white" style="text-shadow:0 0 30px rgba(139,92,246,0.3);">{{ session('fuzzy_rekomendasi') }}</span>
                    <span class="text-lg font-medium text-gray-500">pcs</span>
                </div>
                <p class="text-xs text-gray-500 mt-4 pt-3 border-t border-white/[0.06]">Jumlah pengadaan yang direkomendasikan</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Log Output -->
    <div class="lg:col-span-8">
        @if(session('fuzzy_log'))
        @php $log = session('fuzzy_log'); @endphp
        <div class="dark-card overflow-hidden mb-6" x-data="{ tab: 'defuzzifikasi' }">
            <div class="px-6 py-4 border-b border-white/[0.04] flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Transparansi Proses</h2>
                <span class="px-2 py-1 rounded-md bg-emerald-500/10 text-emerald-400 text-[10px] font-bold border border-emerald-500/20">SUKSES</span>
            </div>

            <!-- Step Tabs -->
            <div class="px-6 py-3 border-b border-white/[0.04] flex gap-2">
                <button @click="tab='fuzzifikasi'" :class="tab==='fuzzifikasi'?'bg-violet-500/20 text-violet-400 border-violet-500/30':'bg-white/[0.03] text-gray-500 border-white/[0.06]'" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-all">1. Fuzzifikasi</button>
                <button @click="tab='inferensi'" :class="tab==='inferensi'?'bg-blue-500/20 text-blue-400 border-blue-500/30':'bg-white/[0.03] text-gray-500 border-white/[0.06]'" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-all">2. Inferensi</button>
                <button @click="tab='defuzzifikasi'" :class="tab==='defuzzifikasi'?'bg-emerald-500/20 text-emerald-400 border-emerald-500/30':'bg-white/[0.03] text-gray-500 border-white/[0.06]'" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-all">3. Defuzzifikasi</button>
            </div>

            <!-- Fuzzifikasi -->
            <div x-show="tab==='fuzzifikasi'" class="p-6" x-transition>
                <div class="mb-5 p-4 rounded-xl bg-white/[0.02] border border-white/[0.06] flex items-center gap-6">
                    <div><span class="text-[10px] font-bold text-gray-500 uppercase">Input Penjualan</span><p class="text-2xl font-black text-violet-400">{{ $log['input']['penjualan'] }}</p></div>
                    <div class="w-px h-10 bg-white/[0.06]"></div>
                    <div><span class="text-[10px] font-bold text-gray-500 uppercase">Input Stok</span><p class="text-2xl font-black text-blue-400">{{ $log['input']['stok'] }}</p></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/[0.06]">
                        <h4 class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-3">Keanggotaan Penjualan</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between"><span class="text-sm text-gray-400">&mu;(Turun)</span><span class="font-mono text-sm font-bold text-violet-400">{{ $log['fuzzifikasi']['penjualan']['Turun'] }}</span></div>
                            <div class="flex justify-between"><span class="text-sm text-gray-400">&mu;(Naik)</span><span class="font-mono text-sm font-bold text-violet-400">{{ $log['fuzzifikasi']['penjualan']['Naik'] }}</span></div>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-white/[0.02] border border-white/[0.06]">
                        <h4 class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-3">Keanggotaan Stok</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between"><span class="text-sm text-gray-400">&mu;(Sedikit)</span><span class="font-mono text-sm font-bold text-blue-400">{{ $log['fuzzifikasi']['stok']['Sedikit'] }}</span></div>
                            <div class="flex justify-between"><span class="text-sm text-gray-400">&mu;(Banyak)</span><span class="font-mono text-sm font-bold text-blue-400">{{ $log['fuzzifikasi']['stok']['Banyak'] }}</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inferensi -->
            <div x-show="tab==='inferensi'" class="p-6" x-transition style="display:none">
                <table class="w-full dark-table text-sm">
                    <thead><tr>
                        <th class="py-2.5 px-4 text-left">Definisi Aturan</th>
                        <th class="py-2.5 px-4 text-center">&alpha; (MIN)</th>
                        <th class="py-2.5 px-4 text-center">Nilai Z</th>
                    </tr></thead>
                    <tbody>
                        @foreach($log['inferensi'] as $rule)
                        <tr>
                            <td class="py-3 px-4 text-xs text-gray-400">
                                <span class="text-violet-400 font-bold">JIKA</span> {{ str_replace('IF', '', str_replace('THEN', '', explode('THEN', $rule['if'])[0])) }}
                                <span class="text-violet-400 font-bold">MAKA</span> {{ $rule['then'] }}
                            </td>
                            <td class="py-3 px-4 text-center"><span class="font-mono font-bold text-blue-400 bg-blue-500/10 px-2 py-0.5 rounded">{{ $rule['alpha'] }}</span></td>
                            <td class="py-3 px-4 text-center"><span class="font-mono font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded">{{ $rule['z'] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Defuzzifikasi -->
            <div x-show="tab==='defuzzifikasi'" class="p-6 flex justify-center" x-transition style="display:none">
                <div class="p-8 rounded-2xl bg-white/[0.02] border border-white/[0.06] text-center max-w-md w-full relative overflow-hidden">
                    <div class="absolute inset-0 opacity-[0.03]" style="background-image:radial-gradient(rgba(139,92,246,0.5) 1px,transparent 1px);background-size:16px 16px;"></div>
                    <div class="relative z-10">
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-[0.2em] mb-6">Rata-rata Terbobot Tsukamoto</p>
                        <div class="flex justify-center items-center font-mono text-xl space-x-4 mb-6">
                            <span class="text-gray-500 font-bold">Z =</span>
                            <div class="flex flex-col items-center">
                                <span class="border-b border-gray-600 px-4 py-1 text-violet-400 font-bold">{{ $log['defuzzifikasi']['total_alpha_z'] }}</span>
                                <span class="px-4 py-1 text-blue-400">{{ $log['defuzzifikasi']['total_alpha'] }}</span>
                            </div>
                            <span class="text-gray-500 font-bold">=</span>
                            <span class="text-white font-bold">{{ $log['defuzzifikasi']['hasil_asli'] }}</span>
                        </div>
                        <div class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-violet-500/10 to-blue-500/10 border border-violet-500/20">
                            <span class="text-sm font-medium text-gray-400 mr-2">Dibulatkan:</span>
                            <span class="text-xl font-black text-white">{{ $log['defuzzifikasi']['hasil_bulat'] }} pcs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="dark-card p-16 text-center border-dashed border-2 border-white/[0.06]">
            <div class="w-16 h-16 mx-auto rounded-full bg-violet-500/10 flex items-center justify-center mb-4 text-violet-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-400 mb-1">Menunggu Eksekusi</h3>
            <p class="text-gray-600 text-sm">Pilih produk target untuk memulai Mesin Kecerdasan Tsukamoto.</p>
        </div>
        @endif

        <!-- Recent History -->
        <div class="mt-6 dark-card overflow-hidden">
            <div class="px-6 py-4 border-b border-white/[0.04]">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Riwayat Eksekusi Terbaru</h3>
            </div>
            <table class="w-full dark-table text-sm">
                <thead><tr>
                    <th class="py-3 px-6 text-left">Waktu</th>
                    <th class="py-3 px-6 text-left">Barang</th>
                    <th class="py-3 px-6 text-center">Penjualan</th>
                    <th class="py-3 px-6 text-center">Stok</th>
                    <th class="py-3 px-6 text-right">Hasil</th>
                </tr></thead>
                <tbody>
                    @foreach($riwayat->take(5) as $r)
                    <tr>
                        <td class="py-3 px-6 text-xs text-gray-600">{{ \Carbon\Carbon::parse($r->tanggal_analisis)->diffForHumans() }}</td>
                        <td class="py-3 px-6 font-medium text-white text-sm">{{ $r->barang->nama_barang }}</td>
                        <td class="py-3 px-6 text-center text-gray-500 font-mono text-xs">{{ $r->penjualan_input }}</td>
                        <td class="py-3 px-6 text-center text-gray-500 font-mono text-xs">{{ $r->stok_input }}</td>
                        <td class="py-3 px-6 text-right"><span class="font-bold text-violet-400">{{ $r->rekomendasi_beli }} pcs</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
