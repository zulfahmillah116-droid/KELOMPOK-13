<x-filament-panels::page>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- KOLOM KIRI: DAFTAR BARANG SEMBAKO -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Input Pencarian -->
            <div class="relative">
                <input 
                    type="text" 
                    wire:model.live="search" 
                    placeholder="Cari sembako (cth: Beras, Saos, Kecap)..." 
                    class="w-full bg-slate-900 border border-slate-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-amber-500"
                />
            </div>

            <!-- Grid Produk -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach($this->products as $product)
                    <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 flex flex-col justify-between hover:border-amber-500 transition duration-200">
                        <div>
                            <div class="text-xs font-semibold text-amber-500 uppercase tracking-wider mb-1">Stok: {{ $product->stok }}</div>
                            <h3 class="text-white font-medium text-base line-clamp-2">{{ $product->nama_barang }}</h3>
                            <p class="text-slate-400 text-sm mt-1">Rp {{ number_format($product->harga_jual ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <button 
                            wire:click="addToCart({{ $product->id }})"
                            class="w-full mt-4 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-2 px-3 rounded-lg text-sm transition"
                        >
                            + Pilih
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- KOLOM KANAN: KERANJANG BELANJA & PEMBAYARAN -->
        <div class="bg-slate-950 border border-slate-800 rounded-xl p-6 h-fit space-y-6">
            <h2 class="text-xl font-bold text-white border-b border-slate-800 pb-3">Keranjang Belanja</h2>

            @if(empty($cart))
                <div class="text-center py-8 text-slate-500 text-sm">Belum ada barang dipilih</div>
            @else
                <div class="space-y-4 max-h-64 overflow-y-auto pr-2">
                    @foreach($cart as $item)
                        <div class="flex justify-between items-center bg-slate-900 p-3 rounded-lg border border-slate-800">
                            <div>
                                <h4 class="text-white text-sm font-medium">{{ $item['nama'] }}</h4>
                                <p class="text-xs text-slate-400">{{ $item['qty'] }} x Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-amber-400 font-semibold text-sm">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                                <button 
                                    wire:click="removeFromCart({{ $item['id'] }})"
                                    class="text-red-500 hover:text-red-400 text-xs"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Totalan & Aksi Bayar -->
            <div class="border-t border-slate-800 pt-4 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-slate-400 font-medium">Total Tagihan:</span>
                    <span class="text-2xl font-black text-amber-500">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                </div>

                <button 
                    wire:click="prosesBayar"
                    @if(empty($cart)) disabled @endif
                    class="w-full bg-emerald-600 hover:bg-emerald-500 disabled:bg-slate-800 disabled:text-slate-600 text-white font-bold py-3 px-4 rounded-xl shadow-lg transition text-center block"
                >
                    Proses & Potong Stok
                </button>
            </div>
        </div>

    </div>
</x-filament-panels::page>
