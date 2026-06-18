<?php

namespace App\Filament\Resources\LogStoks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LogStoksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // ID
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->alignCenter()
                    ->color('gray'),

                // Nama Barang
                TextColumn::make('barang.nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->color('primary'),

                // Jumlah
                TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->alignCenter()
                    ->sortable()
                    ->weight(FontWeight::Bold),

                // Tipe
                TextColumn::make('tipe')
                    ->label('Aktivitas')
                    ->badge()
                    ->alignCenter()
                    ->color(fn (string $state) => match ($state) {
                        'MASUK' => 'success',
                        'KELUAR' => 'danger',
                        default => 'gray',
                    }),

                // Keterangan
                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(50)
                    ->wrap(),

                // Tanggal
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->icon('heroicon-s-clock')
                    ->iconColor('gray'),
            ])

            ->defaultSort('created_at', 'desc')

            ->striped()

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