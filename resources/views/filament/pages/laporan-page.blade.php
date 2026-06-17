<x-filament-panels::page>

    {{-- FILTER --}}
    <x-filament::section>
        <x-slot name="heading">Filter Laporan</x-slot>
        {{ $this->form }}
    </x-filament::section>

    {{-- SUMMARY DASHBOARD --}}
    @php $summary = $this->getSummary(); @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <x-filament::card>
            <p class="text-sm text-gray-500">Total Masuk</p>
            <p class="text-2xl font-bold text-emerald-600">
                {{ number_format($summary['total_masuk']) }}
            </p>
        </x-filament::card>

        <x-filament::card>
            <p class="text-sm text-gray-500">Total Keluar</p>
            <p class="text-2xl font-bold text-red-500">
                {{ number_format($summary['total_keluar']) }}
            </p>
        </x-filament::card>

        <x-filament::card>
            <p class="text-sm text-gray-500">Total Stok</p>
            <p class="text-2xl font-bold text-blue-600">
                {{ number_format($summary['total_stok']) }}
            </p>
        </x-filament::card>

        <x-filament::card>
            <p class="text-sm text-gray-500">Nilai Stok</p>
            <p class="text-2xl font-bold text-amber-600">
                Rp {{ number_format($summary['nilai_stok'], 0, ',', '.') }}
            </p>
        </x-filament::card>

    </div>

    {{-- RINGKASAN DETAIL (BIAR TIDAK RAMAI TABEL) --}}
    <x-filament::section class="mt-4">
        <x-slot name="heading">Ringkasan Aktivitas</x-slot>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">

            <div class="p-4 border rounded-lg">
                <p class="text-gray-500">Barang Masuk</p>
                <p class="text-lg font-bold text-emerald-600">
                    {{ number_format($this->getDataMasuk()->sum('jumlah')) }} unit
                </p>
            </div>

            <div class="p-4 border rounded-lg">
                <p class="text-gray-500">Barang Keluar</p>
                <p class="text-lg font-bold text-red-500">
                    {{ number_format($this->getDataKeluar()->sum('jumlah')) }} unit
                </p>
            </div>

            <div class="p-4 border rounded-lg">
                <p class="text-gray-500">Stok Kritis</p>
                <p class="text-lg font-bold text-yellow-600">
                    {{ $this->getDataStok()->where('stok', '<=', 10)->count() }} barang
                </p>
            </div>

        </div>
    </x-filament::section>

</x-filament-panels::page>