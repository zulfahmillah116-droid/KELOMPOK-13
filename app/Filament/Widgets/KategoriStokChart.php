<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use Filament\Widgets\ChartWidget;

class KategoriStokChart extends ChartWidget
{
    protected ?string $heading = 'Pola Komposisi Volume Stok';
    protected static ?int $sort = 3;

    // Batasi tinggi diagram agar tidak memakan ruang ke bawah
    protected ?string $maxHeight = '240px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $barangs = Barang::with('kategori')->get();

        $grouped = $barangs->groupBy(function ($barang) {
            return $barang->kategori_label;
        });

        $labels = [];
        $volumes = [];

        foreach ($grouped as $kategoriLabel => $items) {
            $labels[] = $kategoriLabel;
            $volumes[] = $items->sum('stok');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Volume Stok',
                    'data' => $volumes,
                    'backgroundColor' => [
                        '#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444',
                        '#06b6d4', '#ec4899', '#14b8a6', '#f43f5e', '#6366f1'
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }
}
