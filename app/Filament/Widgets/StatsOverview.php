<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make('Barang Masuk', 120)
                ->description('Bulan ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([10, 15, 12, 18, 20, 25, 30]),

            Stat::make('Barang Keluar', 85)
                ->description('Bulan ini')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger')
                ->chart([30, 25, 20, 18, 16, 12, 8]),

            Stat::make('Total Stok', '1.847')
                ->description('Tersedia')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info')
                ->chart([100, 120, 140, 180, 200, 220, 250]),

            Stat::make('Nilai Stok', 'Rp 21,4 Jt')
                ->description('Total aset')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning')
                ->chart([5, 10, 15, 12, 18, 20, 22]),

        ];
    }
}