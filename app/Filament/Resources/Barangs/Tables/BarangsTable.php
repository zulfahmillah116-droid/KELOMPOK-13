<?php

namespace App\Filament\Resources\Barangs\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BarangsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto_barang')
                    ->label('Foto')
                    ->disk('public')
                    ->height(50)
                    ->circular(),

                TextColumn::make('kode_barang')
                    ->label('Kode')
                    ->searchable(),

                TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('supplier.nama_supplier')
                    ->label('Supplier')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('kategori_label')
                    ->label('Kategori')
                    ->badge()
                    ->sortable()
                    ->searchable()
                    ->color(fn (?string $state): string => match ($state) {
                        'Beras'        => 'success',
                        'Gula'         => 'warning',
                        'Minyak Goreng'=> 'danger',
                        'Tepung'       => 'primary',
                        'Mie Instan'   => 'info',
                        'Biskuit'      => 'warning',
                        'Air Mineral'  => 'success',
                        'Susu'         => 'primary',
                        'Kecap'        => 'danger',
                        'Saus'         => 'danger',
                        'Pewangi'      => 'info',
                        'Pasta Gigi'   => 'success',
                        'Detergen'     => 'warning',
                        'Saos Sambal'  => 'danger',
                        'Sarden'       => 'primary',
                        'Sikat Gigi'   => 'gray',
                        'Coklat'       => 'danger',
                        default        => 'gray',
                    })
                    ->icon(fn (?string $state): ?string => match ($state) {
                        'Beras'        => 'heroicon-m-cube',
                        'Gula'         => 'heroicon-m-star',
                        'Minyak Goreng'=> 'heroicon-m-fire',
                        'Tepung'       => 'heroicon-m-squares-2x2',
                        'Mie Instan'   => 'heroicon-m-bolt',
                        'Air Mineral'  => 'heroicon-m-beaker',
                        'Susu'         => 'heroicon-m-heart',
                        'Kecap'        => 'heroicon-m-tag',
                        'Biskuit'      => 'heroicon-m-gift',
                        default        => 'heroicon-m-tag',
                    }),

                TextColumn::make('stok')
                    ->label('Stok')
                    ->badge()
                    ->sortable()
                    ->color(fn ($state) => match (true) {
                        $state <= 20  => 'danger',
                        $state <= 50  => 'warning',
                        default       => 'success',
                    }),

                // =====================
                // TAMBAHAN BARU
                // =====================
                TextColumn::make('tanggal_kadaluarsa')
                    ->label('Kadaluarsa')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('—')
                    ->color(fn ($record) => match ($record->status_kadaluarsa) {
                        'kadaluarsa' => 'danger',
                        'kritis'     => 'danger',
                        'mendekati'  => 'warning',
                        default      => 'success',
                    })
                    ->description(fn ($record): ?string => match ($record->status_kadaluarsa) {
                        'kadaluarsa' => 'Sudah kadaluarsa!',
                        'kritis'     => "Sisa {$record->sisa_hari_kadaluarsa} hari",
                        'mendekati'  => "Sisa {$record->sisa_hari_kadaluarsa} hari",
                        'aman'       => "Sisa {$record->sisa_hari_kadaluarsa} hari",
                        default      => null,
                    }),
                // =====================

                TextColumn::make('status_barang')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state) => match ($state) {
                        'AMAN'        => 'success',
                        'PERLU ORDER' => 'warning',
                        'HABIS'       => 'danger',
                        default       => 'gray',
                    }),
            ])
            ->defaultSort('nama_barang')
            ->filters([
                // =====================
                // TAMBAHAN BARU
                // =====================
                SelectFilter::make('status_kadaluarsa')
                    ->label('Status Kadaluarsa')
                    ->options([
                        'kadaluarsa' => '🔴 Sudah Kadaluarsa',
                        'kritis'     => '🟠 Kritis (≤ 7 hari)',
                        'mendekati'  => '🟡 Mendekati (≤ 30 hari)',
                        'aman'       => '🟢 Aman',
                    ])
                    ->query(function ($query, array $data) {
                        if (blank($data['value'])) return $query;

                        return match ($data['value']) {
                            'kadaluarsa' => $query->whereNotNull('tanggal_kadaluarsa')
                                                  ->whereDate('tanggal_kadaluarsa', '<', today()),
                            'kritis'     => $query->whereNotNull('tanggal_kadaluarsa')
                                                  ->whereDate('tanggal_kadaluarsa', '>=', today())
                                                  ->whereDate('tanggal_kadaluarsa', '<=', today()->addDays(7)),
                            'mendekati'  => $query->whereNotNull('tanggal_kadaluarsa')
                                                  ->whereDate('tanggal_kadaluarsa', '>', today()->addDays(7))
                                                  ->whereDate('tanggal_kadaluarsa', '<=', today()->addDays(30)),
                            'aman'       => $query->whereNotNull('tanggal_kadaluarsa')
                                                  ->whereDate('tanggal_kadaluarsa', '>', today()->addDays(30)),
                            default      => $query,
                        };
                    }),
                // =====================
            ])
            ->recordActions([
                EditAction::make()
                    ->label('')
                    ->icon('heroicon-m-pencil-square')
                    ->color('warning'),

                DeleteAction::make()
                    ->label('')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->using(function ($record) {
                        if (method_exists($record, 'kategori')) {
                            $record->kategori()->detach();
                        }
                        if (method_exists($record, 'barangMasuk')) {
                            $record->barangMasuk()->delete();
                        }
                        if (method_exists($record, 'barangKeluar')) {
                            $record->barangKeluar()->delete();
                        }

                        return $record->delete();
                    }),
            ])
            ->recordActionsColumnLabel('Aksi');
    }
}
