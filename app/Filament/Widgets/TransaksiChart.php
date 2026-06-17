<?php

namespace App\Filament\Widgets;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class TransaksiChart extends ChartWidget
{
    protected ?string $heading = 'Analisis Volume Transaksi Logistik';
    protected static ?int $sort = 2;
    
    // Batasi tinggi saja agar proporsional dan tidak raksasa
    protected ?string $maxHeight = '240px';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $months  = collect(range(5, 0))->map(fn ($i) => Carbon::now()->subMonths($i));
        $labels  = $months->map(fn ($m) => $m->translatedFormat('M Y'))->toArray();

        $masuk  = $months->map(fn ($m) => BarangMasuk::whereYear('tanggal', $m->year)
                ->whereMonth('tanggal', $m->month)
                ->sum('jumlah')
        )->toArray();

        $keluar = $months->map(fn ($m) => BarangKeluar::whereYear('tanggal', $m->year)
                ->whereMonth('tanggal', $m->month)
                ->sum('jumlah')
        )->toArray();

        return [
            'datasets' => [
                [
                    'label'           => 'Barang Masuk',
                    'data'            => $masuk,
                    'borderColor'     => '#10b981',
                    'backgroundColor' => '#10b98120',
                    'fill'            => true,
                    'tension'         => 0.3,
                ],
                [
                    'label'           => 'Barang Keluar',
                    'data'            => $keluar,
                    'borderColor'     => '#ef4444',
                    'backgroundColor' => '#ef444420',
                    'fill'            => true,
                    'tension'         => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
