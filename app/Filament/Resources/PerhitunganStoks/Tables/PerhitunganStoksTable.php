<?php

namespace App\Filament\Resources\PerhitunganStoks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PerhitunganStoksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('barang.nama_barang')
                    ->label('Nama Barang')
                    ->sortable(),
                TextColumn::make('barang.stok')
                    ->label('Stok Saat Ini')
                    ->badge()
                    ->sortable(),
                TextColumn::make('rata_penjualan')
                    ->label('Rata Penjualan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('safety_stock')
                    ->label('Safety Stock')
                    ->badge()
                    ->color('warning')
                    ->sortable(),
                TextColumn::make('reorder_point')
                    ->label('Reorder Point')
                    ->badge()
                    ->color('danger')
                    ->sortable(),
                TextColumn::make('status_safety')
                    ->label('Status')
                    ->badge()
                    ->getStateUsing(fn ($record) =>
                        $record->barang->stok <= $record->safety_stock
                            ? 'PERLU ORDER'
                            : 'AMAN'
                    )
                    ->color(fn ($state) => match ($state) {
                        'AMAN' => 'success',
                        'PERLU ORDER' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
