<?php

namespace App\Filament\Resources\LogStoks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LogStokForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1. SELECT BARANG (BISA DIPILIH ULANG)
                Select::make('barang_id')
                    ->label('Barang')
                    ->relationship('barang', 'nama_barang')
                    ->searchable()
                    ->preload()
                    ->required(),

                // 2. SELECT OPERATOR / USER
                Select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                // 3. TIPE TRANSAKSI (MASUK / KELUAR)
                Select::make('tipe_transaksi')
                    ->label('Tipe Transaksi')
                    ->options([
                        'MASUK'  => 'Masuk',
                        'KELUAR' => 'Keluar',
                    ])
                    ->required(),

                // 4. JUMLAH MUTASI (BISA DIKETIK BEBAS)
                TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->required(),

                // 5. STOK SEBELUM
                TextInput::make('stok_sebelum')
                    ->label('Stok Sebelum')
                    ->numeric()
                    ->required(),

                // 6. STOK SESUDAH
                TextInput::make('stok_sesudah')
                    ->label('Stok Sesudah')
                    ->numeric()
                    ->required(),

                // 7. INPUT TANGGAL (FIX AUTO-UPGRADE JAM SEKARANG SAAT CREATE MAUPUN EDIT)
                DateTimePicker::make('tanggal')
                    ->label('Tanggal')
                    ->native(false) // Memunculkan pop-up kalender modern
                    ->displayFormat('d M Y, H:i')
                    ->formatStateUsing(function ($state) {
                        // KUNCI SAKTI EDIT: Jika data lama dari database jamnya 00:00:00, langsung paksa ganti ke jam sekarang
                        if ($state && Str::endsWith((string) $state, '00:00:00')) {
                            return now();
                        }
                        return $state ?? now();
                    })
                    ->default(now()) // KUNCI SAKTI CREATE: Otomatis terisi waktu saat ini saat tambah data baru
                    ->required(),
            ]);
    }
}
