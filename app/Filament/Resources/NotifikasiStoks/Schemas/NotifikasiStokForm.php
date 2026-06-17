<?php

namespace App\Filament\Resources\NotifikasiStoks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class NotifikasiStokForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('barang_id')
                    ->numeric()
                    ->default(null),
                Textarea::make('pesan')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('status_baca')
                    ->options(['BELUM' => 'B e l u m', 'SUDAH' => 'S u d a h'])
                    ->default('BELUM'),
                DateTimePicker::make('tanggal')
                    ->required(),
            ]);
    }
}
