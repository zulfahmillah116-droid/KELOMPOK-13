<?php

namespace App\Filament\Resources\NotifikasiStoks\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;

class NotifikasiStoksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. NAMA BARANG (TEBAL + BIRU UTAMA KHAS FILAMENT)
                TextColumn::make('barang.nama_barang')
                    ->label('Nama Barang')
                    ->weight(FontWeight::Bold)
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                // 2. STOK SAAT INI (BADGE MERAH MENYALA KARENA KRITIS MENDEKATI ROP)
                TextColumn::make('barang.stok')
                    ->label('Stok Saat Ini')
                    ->alignCenter()
                    ->badge()
                    ->color('danger') // Menggunakan boks badge warna merah untuk alert visual
                    ->weight(FontWeight::ExtraBold),

                // 3. PESAN NOTIFIKASI (DIBERI IKON LONCENG SYSTEM DAN DIPAKSA MELEBAR)
                TextColumn::make('pesan')
                    ->label('Pesan Peringatan Sistem')
                    ->icon('heroicon-s-bell-alert') // Menggunakan ikon lonceng solid yang padat
                    ->iconColor('warning') // Ikon berwarna kuning/oranye peringatan
                    ->color('gray.700')
                    ->wrap() // Otomatis turun ke bawah jika teks pesan panjang
                    ->searchable()
                    ->grow(true), // KUNCI LAYOUT: Memaksa kolom pesan menghabiskan sisa ruang kosong di tengah

                // 4. STATUS BACA (BADGE DINAMIS BELUM/SUDAH BACA)
                TextColumn::make('status_baca')
                    ->label('Status Baca')
                    ->badge()
                    ->alignCenter()
                    ->color(fn (string $state): string => match ($state) {
                        'BELUM' => 'danger',  // Badge merah menyala untuk pesan baru
                        'SUDAH' => 'success', // Badge hijau tenang jika sudah diperiksa
                        default => 'gray',
                    }),

                // 5. TANGGAL NOTIFIKASI (SINKRON DENGAN WAKTU TIMEZONE JAKARTA ANDA)
                TextColumn::make('tanggal')
                    ->label('Waktu Peringatan')
                    ->dateTime('d M Y, H:i') // Format tanggal dan jam menit lokal Asia/Jakarta
                    ->icon('heroicon-s-clock')
                    ->iconColor('gray')
                    ->color('gray.600')
                    ->sortable(),
            ])
            ->striped() // Efek baris zebra selang-seling abu-abu & putih agar padat berisi
            ->defaultSort('tanggal', 'desc'); // Notifikasi alert terbaru otomatis melompat di paling atas
    }
}
