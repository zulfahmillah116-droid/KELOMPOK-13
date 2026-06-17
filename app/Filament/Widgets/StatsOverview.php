<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use App\Models\NotifikasiStok;
use App\Models\Supplier;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\HtmlString;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            // TOTAL BARANG
            Stat::make('Total Barang', '')
                ->value(new HtmlString('
                    <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; min-height: 64px;">
                        <div>
                            <span style="font-size: 26px; font-weight: 800; color: #3b82f6; font-family: sans-serif;">' . Barang::count() . '</span>
                            <p style="font-size: 12px; font-weight: 500; color: #6b7280; margin: 4px 0 0 0;">Semua item tercatat</p>
                        </div>
                        <div style="padding: 10px; background: #e8f0fe; color: #3b82f6; border-radius: 12px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l12 6.75" /></svg>
                        </div>
                    </div>
                '))
                ->url(route('filament.admin.resources.barangs.index')),

            // PERLU ORDER
            Stat::make('Perlu Order', '')
                ->value(new HtmlString('
                    <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; min-height: 64px;">
                        <div>
                            <span style="font-size: 26px; font-weight: 800; color: #ef4444; font-family: sans-serif;">' . Barang::whereColumn('stok', '<=', 'reorder_point')->count() . '</span>
                            <p style="font-size: 12px; font-weight: 500; color: #6b7280; margin: 4px 0 0 0;">Stok mendekati ROP</p>
                        </div>
                        <div style="padding: 10px; background: #fce8e6; color: #ef4444; border-radius: 12px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                        </div>
                    </div>
                '))
                ->url(route('filament.admin.resources.barangs.index')),

            // TOTAL SUPPLIER
            Stat::make('Total Supplier', '')
                ->value(new HtmlString('
                    <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; min-height: 64px;">
                        <div>
                            <span style="font-size: 26px; font-weight: 800; color: #10b981; font-family: sans-serif;">' . Supplier::count() . '</span>
                            <p style="font-size: 12px; font-weight: 500; color: #6b7280; margin: 4px 0 0 0;">Pemasok aktif</p>
                        </div>
                        <div style="padding: 10px; background: #e6f4ea; color: #10b981; border-radius: 12px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124l-.047-1.114m-12.72 1.124h6.326m-5.355-10.5h3.141A2.25 2.25 0 0 1 12 6.75v5.25m-6.72-3h6.72m0 0h3.141a2.25 2.25 0 0 1 2.25 2.25v2.25M12 12v5.25M3.375 14.25h17.25m-17.25 0V9.412m17.25 4.838v-4.838a2.25 2.25 0 0 0-2.25-2.25H14.25" /></svg>
                        </div>
                    </div>
                '))
                ->url(route('filament.admin.resources.suppliers.index')),

            // NOTIFIKASI
            Stat::make('Notifikasi', '')
                ->value(new HtmlString('
                    <div style="display: flex; align-items: center; justify-content: space-between; width: 100%; min-height: 64px;">
                        <div>
                            <span style="font-size: 26px; font-weight: 800; color: #f59e0b; font-family: sans-serif;">' . NotifikasiStok::where('status_baca', 'BELUM')->count() . '</span>
                            <p style="font-size: 12px; font-weight: 500; color: #6b7280; margin: 4px 0 0 0;">Belum dibaca</p>
                        </div>
                        <div style="padding: 10px; background: #fef3c7; color: #f59e0b; border-radius: 12px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                            <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a3 3 0 1 1-5.714 0M3.124 7.5A8.969 8.969 0 0 1 5.292 3m13.416 0a8.969 8.969 0 0 1 2.168 4.5" /></svg>
                        </div>
                    </div>
                '))
                ->url(route('filament.admin.resources.notifikasi-stoks.index')),
        ];
    }
}
