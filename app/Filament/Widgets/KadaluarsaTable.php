<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * Widget ini menampilkan daftar barang yang sudah atau mendekati kadaluarsa (≤ 30 hari).
 * Tambahkan ke Dashboard.php pada array $widgets.
 */
class KadaluarsaTable extends BaseWidget
{
    protected static ?string $heading = '⚠️ Barang Mendekati / Sudah Kadaluarsa';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Barang::query()
                    ->whereNotNull('tanggal_kadaluarsa')
                    ->whereDate('tanggal_kadaluarsa', '<=', today()->addDays(30))
                    ->orderBy('tanggal_kadaluarsa', 'asc')
            )
            ->columns([
                TextColumn::make('kode_barang')
                    ->label('Kode')
                    ->searchable(),

                TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable(),

                TextColumn::make('stok')
                    ->label('Stok')
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state <= 20 => 'danger',
                        $state <= 50 => 'warning',
                        default      => 'success',
                    }),

                TextColumn::make('tanggal_kadaluarsa')
                    ->label('Tgl. Kadaluarsa')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn ($record) => match ($record->status_kadaluarsa) {
                        'kadaluarsa' => 'danger',
                        'kritis'     => 'danger',
                        'mendekati'  => 'warning',
                        default      => 'success',
                    }),

                TextColumn::make('sisa_hari_kadaluarsa')
                    ->label('Sisa Hari')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state < 0 ? 'Kadaluarsa' : "{$state} hari")
                    ->color(fn ($record) => match ($record->status_kadaluarsa) {
                        'kadaluarsa' => 'danger',
                        'kritis'     => 'danger',
                        'mendekati'  => 'warning',
                        default      => 'success',
                    }),

                TextColumn::make('supplier.nama_supplier')
                    ->label('Supplier'),
            ]);
    }
}
