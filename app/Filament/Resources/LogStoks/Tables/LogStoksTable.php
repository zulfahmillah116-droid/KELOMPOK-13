<?php

namespace App\Filament\Resources\LogStoks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\Enums\FontWeight;

class LogStoksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. ID LOG (DIKUNCI SLIM AGAR RAPI)
                TextColumn::make('log_id')
                    ->label('ID')
                    ->sortable()
                    ->alignCenter()
                    ->color('gray.500'),

                // 2. NAMA BARANG (TEBAL + WARNA UTAMA)
                TextColumn::make('barang.nama_barang')
                    ->label('Nama Barang')
                    ->weight(FontWeight::Bold)
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                // 3. USER / OPERATOR (DIBERI IKON AKUN)
                TextColumn::make('user.name')
                    ->label('Operator')
                    ->icon('heroicon-s-user-circle')
                    ->iconColor('gray')
                    ->color('gray.700')
                    ->searchable(),

                // 4. TIPE MUTASI (BADGE WARNA KONTRASTING)
                TextColumn::make('tipe_transaksi')
                    ->label('Aktivitas')
                    ->badge()
                    ->alignCenter()
                    ->color(fn (string $state) => match ($state) {
                        'MASUK'  => 'success',  // Hijau Segar
                        'KELUAR' => 'danger',   // Merah Tegas
                        default  => 'gray',
                    }),

                // 5. VOL MUTASI (UX MODERN: OTOMATIS BERI SIMBOL +/- DAN WARNA SESUAI AKTIVITAS)
                TextColumn::make('jumlah')
                    ->label('Vol Mutasi')
                    ->weight(FontWeight::ExtraBold)
                    ->alignCenter()
                    ->formatStateUsing(function ($record, string $state): string {
                        return $record->tipe_transaksi === 'MASUK' ? "+{$state}" : "-{$state}";
                    })
                    ->color(fn ($record): string => $record->tipe_transaksi === 'MASUK' ? 'success' : 'danger')
                    ->sortable(),

                // 6. STOK SEBELUM (WARNA SOFT ABU-ABU BIAR TIDAK DOUBLE FOKUS)
                TextColumn::make('stok_sebelum')
                    ->label('Awal')
                    ->alignCenter()
                    ->color('gray.500')
                    ->weight(FontWeight::Medium),

                // 7. STOK SESUDAH (DIBUNGKUS BADGE INFO SEBAGAI HASIL AKHIR STOK GUDANG)
                TextColumn::make('stok_sesudah')
                    ->label('Akhir')
                    ->alignCenter()
                    ->badge()
                    ->color('info') // Badge Biru Terang untuk Stok Terkini
                    ->weight(FontWeight::Bold),

                // 8. TANGGAL LOG (DIBERI IKON JAM BIAR KECE)
                TextColumn::make('tanggal')
                    ->label('Waktu Kejadian')
                    ->dateTime('d M Y, H:i')
                    ->icon('heroicon-s-clock')
                    ->iconColor('gray')
                    ->color('gray.600')
                    ->sortable(),
            ])
            ->defaultSort('tanggal', 'desc')
            ->striped() // Efek baris zebra selang-seling (Abu-abu & Putih) agar mudah dibaca oleh mata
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
