@extends('layouts.app')
@section('header_title', 'Master Barang')
@section('content')

    <div
        x-data="{ openModal: false, editMode: false, currentId: '', kode: '', nama: '', kategori: '', harga: '', satuan: 'pcs', stok: '', viewMode: 'grid' }">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-sm text-gray-500">{{ $barangs->count() }} produk terdaftar</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex bg-white/[0.03] rounded-lg border border-white/[0.06] overflow-hidden">
                    <button @click="viewMode='grid'"
                        :class="viewMode==='grid'?'bg-violet-500/20 text-violet-400':'text-gray-500'"
                        class="p-2 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                    </button>
                    <button @click="viewMode='list'"
                        :class="viewMode==='list'?'bg-violet-500/20 text-violet-400':'text-gray-500'"
                        class="p-2 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
                <button @click="openModal=true;editMode=false;kode='';nama='';kategori='';harga='';satuan='pcs';stok=''"
                    class="btn-glow text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Tambah Produk
                </button>
            </div>
        </div>

        <!-- Grid View -->
        <div x-show="viewMode==='grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($barangs as $b)
                <div class="kinetic-card overflow-hidden group">
                    <!-- Image -->
                    <div class="h-40 p-4 bg-white flex items-center justify-center relative overflow-hidden">
                        @if($b->gambar)
                            <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->nama_barang }}"
                                class="w-[150%] h-[150%] max-w-none object-contain">
                        @else
                            <div class="text-5xl opacity-30">📦</div>
                        @endif
                        <div class="absolute top-3 right-3">
                            <span
                                class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $b->stok_sekarang <= 10 ? 'bg-red-500/80 text-white' : 'bg-emerald-500/80 text-white' }}">
                                {{ $b->stok_sekarang }} {{ $b->satuan }}
                            </span>
                        </div>
                    </div>
                    <!-- Info -->
                    <div class="p-4">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <span
                                    class="text-[10px] font-bold text-violet-400 uppercase tracking-wider">{{ $b->kode_barang }}</span>
                                <h3 class="text-sm font-bold text-white mt-0.5">{{ $b->nama_barang }}</h3>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 mb-3">
                            @if($b->kategori)
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-white/5 text-gray-400 border border-white/[0.06]">{{ $b->kategori }}</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-violet-300">Rp
                                {{ number_format($b->harga, 0, ',', '.') }}</span>
                            <div class="flex gap-1">
                                <button
                                    @click="openModal=true;editMode=true;currentId={{ Illuminate\Support\Js::from($b->id_barang) }};kode={{ Illuminate\Support\Js::from($b->kode_barang) }};nama={{ Illuminate\Support\Js::from($b->nama_barang) }};kategori={{ Illuminate\Support\Js::from($b->kategori) }};harga={{ Illuminate\Support\Js::from($b->harga) }};satuan={{ Illuminate\Support\Js::from($b->satuan) }};stok={{ Illuminate\Support\Js::from($b->stok_sekarang) }}"
                                    class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-500 hover:text-violet-400 hover:bg-violet-500/10 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <form action="{{ route('barang.destroy', $b->id_barang) }}" method="POST"
                                    onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-500 hover:text-red-400 hover:bg-red-500/10 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- List View -->
        <div x-show="viewMode==='list'" class="dark-card overflow-hidden" style="display:none">
            <table class="w-full dark-table">
                <thead>
                    <tr>
                        <th class="py-3 px-6 text-left">Produk</th>
                        <th class="py-3 px-6 text-left">Kategori</th>
                        <th class="py-3 px-6 text-right">Harga</th>
                        <th class="py-3 px-6 text-right">Stok</th>
                        <th class="py-3 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barangs as $b)
                        <tr>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 p-1 rounded-lg bg-white flex items-center justify-center overflow-hidden">
                                        @if($b->gambar)<img src="{{ asset('storage/' . $b->gambar) }}"
                                            class="w-full h-full object-contain">
                                        @else<span class="text-lg">📦</span>@endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ $b->nama_barang }}</p>
                                        <p class="text-[10px] text-violet-400">{{ $b->kode_barang }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-xs text-gray-500">{{ $b->kategori ?? '-' }}</td>
                            <td class="py-4 px-6 text-right text-sm font-medium text-gray-300">Rp
                                {{ number_format($b->harga, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <span
                                    class="px-2 py-0.5 rounded-full text-xs font-bold {{ $b->stok_sekarang <= 10 ? 'bg-red-500/10 text-red-400 border border-red-500/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' }}">{{ $b->stok_sekarang }}
                                    {{ $b->satuan }}</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end gap-1">
                                    <button
                                        @click="openModal=true;editMode=true;currentId={{ Illuminate\Support\Js::from($b->id_barang) }};kode={{ Illuminate\Support\Js::from($b->kode_barang) }};nama={{ Illuminate\Support\Js::from($b->nama_barang) }};kategori={{ Illuminate\Support\Js::from($b->kategori) }};harga={{ Illuminate\Support\Js::from($b->harga) }};satuan={{ Illuminate\Support\Js::from($b->satuan) }};stok={{ Illuminate\Support\Js::from($b->stok_sekarang) }}"
                                        class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-500 hover:text-violet-400 hover:bg-violet-500/10 transition-colors"><svg
                                            class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg></button>
                                    <form action="{{ route('barang.destroy', $b->id_barang) }}" method="POST"
                                        onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')
                                        <button type="submit"
                                            class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-500 hover:text-red-400 hover:bg-red-500/10 transition-colors"><svg
                                                class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal -->
        <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="openModal=false"></div>
            <div class="relative z-10 w-full max-w-lg dark-card border border-white/[0.08] shadow-2xl" x-transition>
                <div class="p-6 border-b border-white/[0.06] flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white" x-text="editMode?'Edit Produk':'Tambah Produk Baru'"></h3>
                    <button @click="openModal=false" class="text-gray-500 hover:text-gray-300"><svg class="w-5 h-5"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg></button>
                </div>
                <form :action="editMode?'/barang/'+currentId:'{{ route('barang.store') }}'" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Kode Barang</label>
                                <input type="text" name="kode_barang" x-model="kode" required class="input-dark"
                                    placeholder="BRG001">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Kategori</label>
                                <input type="text" name="kategori" x-model="kategori" class="input-dark"
                                    placeholder="Bahan Pokok">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Nama Produk</label>
                            <input type="text" name="nama_barang" x-model="nama" required class="input-dark"
                                placeholder="Minyak Goreng 1L">
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Harga (Rp)</label>
                                <input type="number" name="harga" x-model="harga" class="input-dark" placeholder="0">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Satuan</label>
                                <input type="text" name="satuan" x-model="satuan" class="input-dark" placeholder="pcs">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-400 mb-1.5">Stok</label>
                                <input type="number" name="stok_sekarang" x-model="stok" required class="input-dark"
                                    placeholder="0">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-400 mb-1.5">Gambar Produk</label>
                            <input type="file" name="gambar" accept="image/*"
                                class="input-dark text-sm file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-violet-500/20 file:text-violet-400 file:font-medium file:text-xs file:cursor-pointer">
                        </div>
                    </div>
                    <div class="p-6 border-t border-white/[0.06] flex justify-end gap-3">
                        <button type="button" @click="openModal=false" class="btn-ghost text-sm">Batal</button>
                        <button type="submit" class="btn-glow text-sm">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection