<x-filament-panels::page>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-lg">
            <p class="text-sm opacity-80">Barang Masuk</p>
            <h2 class="text-4xl font-bold">{{ $totalMasuk }}</h2>
        </div>

        <div class="bg-gradient-to-r from-red-500 to-rose-600 rounded-2xl p-6 text-white shadow-lg">
            <p class="text-sm opacity-80">Barang Keluar</p>
            <h2 class="text-4xl font-bold">{{ $totalKeluar }}</h2>
        </div>

        <div class="bg-gradient-to-r from-blue-500 to-cyan-600 rounded-2xl p-6 text-white shadow-lg">
            <p class="text-sm opacity-80">Total Stok</p>
            <h2 class="text-4xl font-bold">{{ number_format($totalStok) }}</h2>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-fuchsia-600 rounded-2xl p-6 text-white shadow-lg">
            <p class="text-sm opacity-80">Nilai Stok</p>
            <h2 class="text-3xl font-bold">
                Rp {{ number_format($nilaiStok,0,',','.') }}
            </h2>
        </div>

    </div>

</x-filament-panels::page>