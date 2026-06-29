@extends('layouts.app')
@section('header_title', 'Dashboard')
@section('content')

<!-- Bento Grid Layout -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <!-- Stat 1 -->
    <div class="kinetic-card p-5 relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-violet-500/10 transition-transform duration-500 group-hover:scale-[2]"></div>
        <div class="relative z-10">
            <div class="w-10 h-10 rounded-xl bg-violet-500/10 text-violet-400 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Total Barang</p>
            <p class="text-3xl font-black text-white tracking-tight">{{ $totalBarang }}</p>
        </div>
    </div>

    <!-- Stat 2 -->
    <div class="kinetic-card p-5 relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-blue-500/10 transition-transform duration-500 group-hover:scale-[2]"></div>
        <div class="relative z-10">
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Terjual Bulan Ini</p>
            <p class="text-3xl font-black text-white tracking-tight">{{ $totalPenjualanBulanIni }}</p>
        </div>
    </div>

    <!-- Stat 3: Stock Value -->
    <div class="kinetic-card p-5 relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-emerald-500/10 transition-transform duration-500 group-hover:scale-[2]"></div>
        <div class="relative z-10">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Nilai Stok</p>
            <p class="text-2xl font-black text-white tracking-tight">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Stat 4: Critical Alert -->
    <div class="kinetic-card p-5 relative overflow-hidden group cursor-pointer" onclick="window.location.href='{{ route('fuzzy.index') }}'">
        <div class="absolute inset-0 bg-gradient-to-br from-red-500/5 to-orange-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-red-500/10 text-red-400 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                @if($stokKritis->count() > 0)
                <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
                @endif
            </div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Stok Kritis</p>
            <p class="text-3xl font-black text-red-400 tracking-tight">{{ $stokKritis->count() }}</p>
        </div>
    </div>
</div>

<!-- Row 2: Chart + Critical Table -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <!-- Sales Chart (2 cols) -->
    <div class="lg:col-span-2 dark-card p-6 overflow-hidden">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-sm font-bold text-white">Tren Penjualan</h3>
                <p class="text-xs text-gray-500 mt-0.5">Performa 6 bulan terakhir</p>
            </div>
            <span class="px-2 py-1 rounded-md bg-emerald-500/10 text-emerald-400 text-[10px] font-bold border border-emerald-500/20">AKTIF</span>
        </div>
        <div class="flex items-end justify-between gap-3 h-40">
            @php
                $totals = array_column($chartData, 'total');
                $maxChart = max([...$totals, 1]);
                $minChart = min($totals);
                // Create a baseline at 60% of the minimum value so differences are visually amplified
                $baseline = ($maxChart === $minChart) ? 0 : floor($minChart * 0.6);
                $range = max($maxChart - $baseline, 1);
            @endphp
            @foreach($chartData as $d)
            <div class="flex-1 h-full flex flex-col justify-end items-center gap-2">
                <span class="text-[10px] font-bold text-gray-400">{{ $d['total'] }}</span>
                @php
                    $barPercent = $d['total'] > 0 ? max(8, (($d['total'] - $baseline) / $range) * 100) : 0;
                @endphp
                <div class="w-full rounded-t-lg bg-gradient-to-t from-violet-600/60 to-violet-400/20 transition-all duration-500 hover:from-violet-500 hover:to-violet-300/40 cursor-default relative group" style="height: {{ $barPercent }}%;">
                    <div class="absolute inset-0 rounded-t-lg bg-violet-400/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <span class="text-[10px] font-medium text-gray-600">{{ $d['bulan'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Top Products -->
    <div class="dark-card p-6 overflow-hidden">
        <h3 class="text-sm font-bold text-white mb-4">Paling Laris</h3>
        <div class="space-y-3">
            @forelse($topBarang as $idx => $tp)
            <div class="flex items-center gap-3 p-2 rounded-lg hover:bg-white/[0.03] transition-colors">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-black {{ $idx === 0 ? 'bg-yellow-500/20 text-yellow-400' : 'bg-white/5 text-gray-500' }}">{{ $idx + 1 }}</span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-300 truncate">{{ $tp->barang->nama_barang ?? 'N/A' }}</p>
                </div>
                <span class="text-sm font-bold text-violet-400">{{ $tp->total_jual }}</span>
            </div>
            @empty
            <p class="text-xs text-gray-600 text-center py-4">Belum ada data penjualan bulan ini</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Row 3: Critical Stock Table -->
<div class="dark-card overflow-hidden">
    <div class="px-6 py-4 border-b border-white/[0.04] flex items-center justify-between">
        <div class="flex items-center gap-3">
            @if($stokKritis->count() > 0)<span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>@endif
            <h3 class="text-sm font-bold text-white">Kandidat Restock</h3>
        </div>
        <a href="{{ route('fuzzy.index') }}" class="btn-ghost text-xs !py-1.5 !px-3">Buka Kalkulator →</a>
    </div>
    <table class="w-full dark-table">
        <thead><tr>
            <th class="py-3 px-6 text-left">Kode</th>
            <th class="py-3 px-6 text-left">Produk</th>
            <th class="py-3 px-6 text-left">Kategori</th>
            <th class="py-3 px-6 text-right">Stok</th>
        </tr></thead>
        <tbody>
            @forelse($stokKritis as $b)
            <tr>
                <td class="py-4 px-6"><span class="px-2 py-0.5 rounded bg-white/5 text-xs font-semibold text-gray-400">{{ $b->kode_barang }}</span></td>
                <td class="py-4 px-6 font-medium text-white text-sm">{{ $b->nama_barang }}</td>
                <td class="py-4 px-6 text-xs text-gray-500">{{ $b->kategori ?? '-' }}</td>
                <td class="py-4 px-6 text-right">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-500/10 text-red-400 border border-red-500/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>{{ $b->stok_sekarang }} {{ $b->satuan }}
                    </span>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="py-12 text-center text-gray-600 text-sm">
                <div class="w-12 h-12 mx-auto rounded-full bg-emerald-500/10 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                Semua produk memiliki stok yang aman
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
