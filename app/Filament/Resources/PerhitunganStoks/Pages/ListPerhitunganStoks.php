<?php

namespace App\Filament\Resources\PerhitunganStoks\Pages;

use App\Filament\Resources\PerhitunganStoks\PerhitunganStokResource;
use Filament\Resources\Pages\ListRecords;

class ListPerhitunganStoks extends ListRecords
{
    protected static string $resource = PerhitunganStokResource::class;

    protected function getHeaderActions(): array
    {
        // Tombol "New" dihapus secara sengaja.
        // Data perhitungan stok otomatis dibuat/diperbarui oleh sistem
        // (lihat method syncPerhitungan() di App\Models\Barang) setiap kali
        // data Barang disimpan. Membuat data manual lewat sini akan selalu
        // gagal karena constraint unique pada kolom barang_id.
        return [];
    }
}