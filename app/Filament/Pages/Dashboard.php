<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\TransaksiChart;
use App\Filament\Widgets\KategoriStokChart;
use App\Filament\Widgets\StokKritisTable;
use App\Filament\Widgets\KadaluarsaTable;
use Filament\Pages\Dashboard as BaseDashboard;
use BackedEnum;

class Dashboard extends BaseDashboard
{
    protected static string $routePath = '/';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Dashboard Persediaan Sembako';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home';

    /**
     * FIX: Menghapus tipe data 'string' agar kompatibel dengan class bawaan Filament (array|int).
     */
    public function getColumns(): int | array
    {
        return [
            'sm' => 1,
            'md' => 1,
            'lg' => 2, 
        ];
    }

    public function getWidgets(): array
    {
        return [
            StatsOverview::class,     // Baris 1: 4 Kartu Statistik (Full Lebar)
            TransaksiChart::class,    // Baris 2 Kiri: Grafik Transaksi (Setengah Lebar)
            KategoriStokChart::class, // Baris 2 Kanan: Diagram Donat (Setengah Lebar)
            StokKritisTable::class,   // Baris 3 Kiri: Tabel Kritis (Setengah Lebar)
            KadaluarsaTable::class,   // Baris 3 Kanan: Tabel Kadaluarsa (Setengah Lebar)
        ];
    }
}
