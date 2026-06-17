<?php

namespace App\Filament\Resources\PerhitunganStoks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PerhitunganStokForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('barang_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('rata_penjualan')
                    ->numeric()
                    ->default(null),
                TextInput::make('safety_stock')
                    ->numeric()
                    ->default(null),
                TextInput::make('reorder_point')
                    ->numeric()
                    ->default(null),
                DatePicker::make('tanggal_hitung'),
            ]);
    }
}
