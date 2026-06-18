<?php

namespace App\Filament\Resources\BarangMasuks\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Enums\FontWeight;

class BarangMasuksTable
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

                // 2. NAMA BARANG UTAMA + DETAIL KODE BARANG DI BAWAHNYA (UX BERLAPIS)
                TextColumn::make('barang.nama_barang')
                    ->label('Detail Produk')
                    ->weight(FontWeight::Bold)
                    ->color('success') // Warna hijau sukses menandakan stok bertambah
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record): string => 'Kode: ' . ($record->barang->kode_barang ?? '-')), 

                // 3. PETUGAS DENGAN IKON SOLID 
                TextColumn::make('user.name') // Sesuaikan jika nama relasi di tempat Anda 'petugas' atau 'user.name'
                    ->label('Penerima')
                    ->icon('heroicon-s-user-circle')
                    ->iconColor('gray')
                    ->weight(FontWeight::Medium)
                    ->color('gray.700')
                    ->sortable(),

                // 4. TANGGAL MASUK (MENGGUNAKAN 'tanggal' BIAR AMAN DARI ERROR SQL)
                TextColumn::make('tanggal')
                    ->label('Waktu Masuk')
                    ->date('d F Y') // Dieja penuh (contoh: 15 Juni 2026)
                    ->icon('heroicon-s-arrow-down-tray') // Ikon unduh/masuk logistik
                    ->iconColor('success')
                    ->color('gray.600')
                    ->sortable(),

                // 5. VOLUME JUMLAH DENGAN BADGE KONTRASTING SEGAR
                TextColumn::make('jumlah')
                    ->label('Volume Masuk')
                    ->alignCenter()
                    ->badge()
                    ->weight(FontWeight::ExtraBold)
                    ->size('lg') 
                    ->color(fn (string $state): string => match (true) {
                        $state >= 10 => 'success', // Hijau tua jika masuk banyak (bagus untuk pasokan)
                        $state >= 5  => 'info',    // Biru jika sedang
                        default => 'gray',         // Abu-abu jika sedikit
                    })
                    ->sortable(),
            ])
            ->striped() // Efek baris zebra selang-seling agar tidak monoton putih datar
            ->defaultSort('tanggal', 'desc'); // Urutkan transaksi pasokan terbaru di paling atas
    }
}