<?php

namespace App\Filament\Resources\BarangKeluars\Schemas;

use App\Models\Barang;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BarangKeluarForm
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

                Hidden::make('user_id')
                    ->default(fn () => auth()->id())
                    ->dehydrated(true),

                DateTimePicker::make('tanggal')
                    ->label('Tanggal & Waktu Keluar')
                    ->native(false)
                    ->displayFormat('d M Y, H:i')
                    ->required()
                    ->default(now()),

                TextInput::make('jumlah')
                    ->label('Jumlah Keluar')
                    ->required()
                    ->numeric()
                    ->minValue(1),
            ]);
    }
}