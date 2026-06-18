<?php

namespace App\Filament\Resources\LogStoks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LogStokForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1. SELECT BARANG
                Select::make('barang_id')
                    ->label('Barang')
                    ->relationship('barang', 'nama_barang')
                    ->searchable()
                    ->preload()
                    ->required(),

                // 2. JUMLAH MUTASI
                TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->required(),

                // 3. TIPE (SESUAI KOLOM ASLI 'tipe')
                Select::make('tipe')
                    ->label('Tipe')
                    ->options([
                        'MASUK'  => 'Masuk',
                        'KELUAR' => 'Keluar',
                    ])
                    ->required(),

                // 4. KETERANGAN
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3)
                    ->nullable(),
            ]);
    }
}