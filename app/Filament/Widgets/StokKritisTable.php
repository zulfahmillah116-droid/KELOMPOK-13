<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\Barang;

class StokKritisTable extends BaseWidget
{
    protected static ?string $heading = 'Barang Stok Kritis';
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Barang::whereColumn('stok', '<=', 'reorder_point')
                    ->orderBy('stok')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('kode_barang')
                    ->label('Kode'),

                Tables\Columns\TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable(),

                Tables\Columns\TextColumn::make('stok')
                    ->label('Stok')
                    ->badge()
                    ->color('danger'),

                Tables\Columns\TextColumn::make('reorder_point')
                    ->label('ROP'),

                Tables\Columns\TextColumn::make('safety_stock')
                    ->label('Safety Stock'),

                Tables\Columns\TextColumn::make('supplier.nama_supplier')
                    ->label('Supplier'),
            ])
            ->emptyStateDescription('Belum ada barang dengan stok di atau di bawah ROP. Tambah barang atau periksa pengaturan stok untuk memastikan data terisi.');
    }
}