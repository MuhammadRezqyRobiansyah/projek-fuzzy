@extends('layouts.app')
@section('header_title', 'Kasir (POS)')
@section('content')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6" x-data="posSystem()">
        <!-- Bagian Etalase Produk -->
        <div class="lg:col-span-8 flex flex-col gap-4">
            <!-- Pencarian -->
            <div class="dark-card p-4 flex items-center gap-3">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" x-model="search" placeholder="Cari nama atau kode produk..."
                    class="bg-transparent border-none outline-none text-white w-full text-sm placeholder-gray-500">
            </div>

            <!-- Daftar Produk -->
            <div
                class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 overflow-y-auto max-h-[calc(100vh-220px)] pr-2 custom-scrollbar">
                <template x-for="b in filteredBarangs" :key="b.id_barang">
                    <div @click="addToCart(b)"
                        class="dark-card overflow-hidden cursor-pointer group hover:border-violet-500/30 transition-colors relative"
                        :class="{'opacity-50 pointer-events-none': b.stok_sekarang <= 0}">
                        <!-- Gambar -->
                        <div class="h-32 p-4 bg-white flex items-center justify-center relative overflow-hidden">
                            <template x-if="b.gambar">
                                <img :src="'/storage/' + b.gambar" :alt="b.nama_barang"
                                    class="w-[150%] h-[150%] object-contain">
                            </template>
                            <template x-if="!b.gambar">
                                <span class="text-4xl opacity-30">📦</span>
                            </template>
                            <div class="absolute top-2 right-2">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold"
                                    :class="b.stok_sekarang > 10 ? 'bg-emerald-500/80 text-white' : 'bg-red-500/80 text-white'"
                                    x-text="'Stok: ' + b.stok_sekarang"></span>
                            </div>
                        </div>
                        <!-- Info -->
                        <div class="p-3">
                            <p class="text-[10px] font-bold text-violet-400 uppercase truncate" x-text="b.kode_barang"></p>
                            <h3 class="text-sm font-bold text-white mt-1 truncate" x-text="b.nama_barang"></h3>
                            <p class="text-sm font-black text-emerald-400 mt-2" x-text="formatRupiah(b.harga)"></p>
                        </div>
                    </div>
                </template>
                <div x-show="filteredBarangs.length === 0" class="col-span-full py-12 text-center text-gray-500">
                    Produk tidak ditemukan.
                </div>
            </div>
        </div>

        <!-- Bagian Keranjang (Cart) -->
        <div
            class="lg:col-span-4 h-[calc(100vh-140px)] flex flex-col dark-card border border-violet-500/20 shadow-2xl shadow-violet-900/10 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-violet-500/10 rounded-full blur-3xl"></div>

            <!-- Cart Header -->
            <div class="p-4 border-b border-white/[0.06] flex items-center justify-between relative z-10">
                <h2 class="text-lg font-black text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Keranjang
                </h2>
                <button @click="clearCart" x-show="cart.length > 0"
                    class="text-xs text-red-400 hover:text-red-300 font-bold px-2 py-1 bg-red-500/10 rounded">Kosongkan</button>
            </div>

            <!-- Cart Items -->
            <div class="flex-1 overflow-y-auto p-4 space-y-3 custom-scrollbar relative z-10">
                <template x-for="(item, index) in cart" :key="index">
                    <div class="p-3 rounded-xl bg-white/[0.03] border border-white/[0.05] flex gap-3">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-bold text-white truncate" x-text="item.nama_barang"></h4>
                            <p class="text-xs text-violet-400 font-semibold mt-1" x-text="formatRupiah(item.harga)"></p>
                        </div>
                        <div class="flex flex-col items-end gap-2 shrink-0">
                            <div class="flex items-center gap-2 bg-black/40 rounded-lg p-1 border border-white/[0.05]">
                                <button @click="decreaseQty(index)"
                                    class="w-6 h-6 rounded bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-colors">-</button>
                                <span class="w-6 text-center text-sm font-bold text-white" x-text="item.qty"></span>
                                <button @click="increaseQty(index)"
                                    class="w-6 h-6 rounded bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-colors">+</button>
                            </div>
                            <p class="text-sm font-black text-white" x-text="formatRupiah(item.harga * item.qty)"></p>
                        </div>
                    </div>
                </template>
                <div x-show="cart.length === 0"
                    class="h-full flex flex-col items-center justify-center text-gray-500 opacity-50">
                    <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <p class="text-sm font-medium">Keranjang masih kosong</p>
                </div>
            </div>

            <!-- Checkout Panel -->
            <div class="p-5 border-t border-white/[0.06] bg-black/20 backdrop-blur-xl relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-gray-400 text-sm font-medium">Total Tagihan</span>
                    <span class="text-2xl font-black text-emerald-400" x-text="formatRupiah(totalCart)"></span>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Uang Tunai
                        (Cash)</label>
                    <div style="position: relative;">
                        <span
                            style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-weight: 700; font-size: 14px; pointer-events: none;">Rp</span>
                        <input type="number" x-model.number="cash"
                            style="width: 100%; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 12px 16px 12px 48px; color: #fff; font-weight: 700; font-size: 16px; outline: none; transition: border-color 0.3s;"
                            onfocus="this.style.borderColor='rgba(139,92,246,0.5)'"
                            onblur="this.style.borderColor='rgba(255,255,255,0.1)'" placeholder="0">
                    </div>
                    <div class="flex items-center gap-2 mt-2">
                        <template x-for="nominal in [50000, 100000, 200000]">
                            <button @click="cash = nominal"
                                class="flex-1 py-1 bg-white/5 hover:bg-white/10 rounded border border-white/[0.05] text-xs font-bold text-gray-300 transition-colors"
                                x-text="formatRupiah(nominal).replace('Rp ', '')"></button>
                        </template>
                        <button @click="cash = totalCart"
                            class="flex-1 py-1 bg-violet-500/20 hover:bg-violet-500/30 rounded border border-violet-500/20 text-xs font-bold text-violet-300 transition-colors">Uang
                            Pas</button>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-5" x-show="cash > 0">
                    <span class="text-gray-400 text-xs font-medium">Kembalian</span>
                    <span class="text-lg font-bold" :class="cash >= totalCart ? 'text-white' : 'text-red-400'"
                        x-text="cash >= totalCart ? formatRupiah(cash - totalCart) : 'Uang Kurang'"></span>
                </div>

                <button @click="processCheckout" :disabled="cart.length === 0 || cash < totalCart || isProcessing"
                    class="btn-glow w-full py-4 text-sm font-bold flex items-center justify-center gap-2"
                    :class="{'opacity-50 cursor-not-allowed': cart.length === 0 || cash < totalCart || isProcessing}">
                    <svg x-show="isProcessing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span x-text="isProcessing ? 'Memproses...' : 'Proses Pembayaran'"></span>
                </button>
            </div>
        </div>

        <!-- Area Struk Tersembunyi (Akan dirender oleh server) -->
        <div id="printArea" class="hidden"></div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('posSystem', () => ({
                barangs: @json($barangs),
                search: '',
                cart: [],
                cash: '',
                isProcessing: false,

                get filteredBarangs() {
                    if (this.search === '') return this.barangs;
                    const q = this.search.toLowerCase();
                    return this.barangs.filter(b => b.nama_barang.toLowerCase().includes(q) || b.kode_barang.toLowerCase().includes(q));
                },

                get totalCart() {
                    return this.cart.reduce((total, item) => total + (item.harga * item.qty), 0);
                },

                addToCart(barang) {
                    if (barang.stok_sekarang <= 0) return;

                    const index = this.cart.findIndex(i => i.id_barang === barang.id_barang);
                    if (index !== -1) {
                        if (this.cart[index].qty < barang.stok_sekarang) {
                            this.cart[index].qty++;
                        } else {
                            alert('Stok maksimum tercapai!');
                        }
                    } else {
                        this.cart.push({
                            id_barang: barang.id_barang,
                            nama_barang: barang.nama_barang,
                            harga: barang.harga,
                            qty: 1,
                            max_stok: barang.stok_sekarang
                        });
                    }
                },

                increaseQty(index) {
                    if (this.cart[index].qty < this.cart[index].max_stok) {
                        this.cart[index].qty++;
                    }
                },

                decreaseQty(index) {
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty--;
                    } else {
                        this.cart.splice(index, 1);
                    }
                },

                clearCart() {
                    if (confirm('Kosongkan keranjang?')) this.cart = [];
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
                },

                async processCheckout() {
                    if (this.cart.length === 0 || this.cash < this.totalCart || this.isProcessing) return;

                    this.isProcessing = true;

                    try {
                        const response = await fetch('{{ route('kasir.checkout') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                items: this.cart,
                                cash: this.cash
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            // Update stok lokal agar tidak perlu refresh penuh
                            this.cart.forEach(item => {
                                const bIndex = this.barangs.findIndex(b => b.id_barang === item.id_barang);
                                if (bIndex !== -1) this.barangs[bIndex].stok_sekarang -= item.qty;
                            });

                            // Reset Keranjang
                            this.cart = [];
                            this.cash = '';

                            // Print Struk using hidden iframe
                            let printFrame = document.getElementById('printFrame');
                            if (!printFrame) {
                                printFrame = document.createElement('iframe');
                                printFrame.id = 'printFrame';
                                printFrame.style.position = 'fixed';
                                printFrame.style.right = '0';
                                printFrame.style.bottom = '0';
                                printFrame.style.width = '0';
                                printFrame.style.height = '0';
                                printFrame.style.border = '0';
                                document.body.appendChild(printFrame);
                            }

                            const doc = printFrame.contentWindow.document;
                            doc.open();
                            doc.write('<html><head><title>Struk Pembelian<\/title><\/head><body style="margin:0;padding:0;">' + data.struk + '<\/body><\/html>');
                            doc.close();

                            // Wait a tiny bit for the iframe to load, then print
                            setTimeout(() => {
                                printFrame.contentWindow.focus();
                                printFrame.contentWindow.print();
                            }, 100);

                        } else {
                            alert('Error: ' + data.message);
                        }
                    } catch (error) {
                        console.error(error);
                        alert('Terjadi kesalahan jaringan.');
                    } finally {
                        this.isProcessing = false;
                    }
                }
            }))
        })
    </script>

    <style>
        /* Print Styles */
        @media print {
            @page {
                margin: 0;
                size: 80mm 297mm;
            }

            body {
                margin: 0;
                padding: 10px;
                background: white;
                color: black;
                font-family: monospace;
            }

            .no-print {
                display: none !important;
            }

            #printArea {
                display: block !important;
            }
        }
    </style>

@endsection