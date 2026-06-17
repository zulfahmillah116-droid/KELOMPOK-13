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
                    ->circular()
                    ->size(40)
                    ->defaultImageUrl(url('https://placehold.co📦')),

                // 2. NAMA BARANG UTAMA + DETAIL KODE BARANG DI BAWAHNYA (UX BERLAPIS)
                TextColumn::make('barang.nama_barang')
                    ->label('Detail Produk')
                    ->weight(FontWeight::Bold)
                    ->color('primary')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record): string => 'Kode: ' . ($record->barang->kode_barang ?? '-')), 

                // 3. PETUGAS DENGAN IKON SOLID (SESUAIKAN DENGAN RELASI USER ANDA)
                TextColumn::make('user.name') 
                    ->label('Penanggung Jawab')
                    ->icon('heroicon-s-user-circle')
                    ->iconColor('gray')
                    ->weight(FontWeight::Medium)
                    ->color('gray.700')
                    ->sortable(),

                // 4. FIX: MENGGANTI 'tanggal_keluar' MENJADI 'tanggal' SESUAI DATABASE ANDA
                TextColumn::make('tanggal')
                    ->label('Waktu Rilis')
                    ->date('d F Y') 
                    ->icon('heroicon-s-clock')
                    ->iconColor('primary')
                    ->color('gray.600')
                    ->sortable(),

                // 5. VOLUME JUMLAH DENGAN BADGE BESAR KONTRASTING TAJAM
                TextColumn::make('jumlah')
                    ->label('Volume Keluar')
                    ->alignCenter()
                    ->badge()
                    ->weight(FontWeight::ExtraBold)
                    ->size('lg') 
                    ->color(fn (string $state): string => match (true) {
                        $state >= 10 => 'danger',  
                        $state >= 5  => 'warning', 
                        default => 'success',      
                    })
                    ->sortable(),
            ])
            ->striped() 
            ->defaultSort('tanggal', 'desc'); // FIX: Mengurutkan berdasarkan kolom 'tanggal' terbaru
    }
}
