<?php

namespace App\Filament\Resources\BarangKeluars\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Enums\FontWeight;

class BarangKeluarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. FOTO BARANG MINI BULAT PREMIUM
                ImageColumn::make('barang.foto_barang')
                    ->label('Visual')
                    ->disk('public')
                    ->circular()
                    ->size(40)
                    ->defaultImageUrl(url('https://placehold.co/40x40?text=N/A')),

                // 2. NAMA BARANG UTAMA + DETAIL KODE BARANG DI BAWAHNYA
                TextColumn::make('barang.nama_barang')
                    ->label('Detail Produk')
                    ->weight(FontWeight::Bold)
                    ->color('primary')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record): string => 'Kode: ' . ($record->barang->kode_barang ?? '-')), 

                // 3. PETUGAS PENANGGUNG JAWAB
                TextColumn::make('user.name') 
                    ->label('Penanggung Jawab')
                    ->icon('heroicon-s-user-circle')
                    ->iconColor('gray')
                    ->weight(FontWeight::Medium)
                    ->color('gray')
                    ->default('Staf Gudang')
                    ->sortable(),

                // 4. WAKTU RILIS (Membaca kolom 'tanggal' dari Workbench)
                TextColumn::make('tanggal')
                    ->label('Waktu Rilis')
                    ->date('d F Y') 
                    ->icon('heroicon-s-clock')
                    ->iconColor('primary')
                    ->color('gray')
                    ->sortable(),

                // 5. VOLUME JUMLAH DENGAN BADGE BESAR KONTRASTING TAJAM
                TextColumn::make('jumlah')
                    ->label('Volume Keluar')
                    ->alignCenter()
                    ->badge()
                    ->weight(FontWeight::ExtraBold)
                    ->color(fn (string $state): string => match (true) {
                        (int)$state >= 10 => 'danger',  
                        (int)$state >= 5  => 'warning', 
                        default => 'success',      
                    })
                    ->sortable(),
            ])
            ->striped(); 
            // PERBAIKAN: Menghapus ->defaultSort() kustom yang menyumbat pemanggilan 20 data Anda
    }
}