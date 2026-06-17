<?php

namespace App\Filament\Resources\BarangMasuks\Schemas;

use App\Models\Barang;
use Filament\Forms\Components\DateTimePicker; // FIX: Menggunakan komponen pemilih waktu jam & menit
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BarangMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('barang_id')
                    ->label('Kode Barang')
                    ->options(Barang::all()->pluck('kode_barang', 'barang_id'))
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $barang = Barang::find($get('barang_id'));
                        if ($barang) {
                            $set('nama_barang', $barang->nama_barang);
                            $set('stok_tersedia', $barang->stok);
                        }
                    }),

                TextInput::make('nama_barang')
                    ->label('Nama Barang')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('stok_tersedia')
                    ->label('Stok Tersedia')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('user_id')
                    ->label('User ID')
                    ->required()
                    ->numeric()
                    ->default(auth()->id()),

                // FIX: Diubah menjadi DateTimePicker untuk menyertakan jam menit otomatis sesuai waktu lokal laptop
                DateTimePicker::make('tanggal')
                    ->label('Tanggal & Waktu Masuk')
                    ->native(false) // Memunculkan jendela kalender melayang yang elegan
                    ->displayFormat('d M Y, H:i') // Mengunci format waktu rapi
                    ->required()
                    ->default(now()), // KUNCI UTAMA: Mengisi otomatis hari ini lengkap dengan jam menit saat ini

                TextInput::make('jumlah')
                    ->label('Jumlah Masuk')
                    ->required()
                    ->numeric()
                    ->minValue(1),
            ]);
    }
}
