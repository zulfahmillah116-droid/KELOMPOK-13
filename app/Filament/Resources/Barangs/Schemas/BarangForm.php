<?php

namespace App\Filament\Resources\Barangs\Schemas;

use App\Models\Supplier;
use App\Models\Kategori;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BarangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_barang')
                    ->label('Kode Barang')
                    ->default(null),

                TextInput::make('nama_barang')
                    ->label('Nama Barang')
                    ->required(),

                Select::make('supplier_id')
                    ->label('Supplier')
                    ->options(Supplier::pluck('nama_supplier', 'supplier_id'))
                    ->required()
                    ->searchable(),

                // =====================
                // TAMBAHAN BARU: KATEGORI
                // =====================
                Select::make('kategori')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama_kategori')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->options(Kategori::pluck('nama_kategori', 'kategori_id')),
                // =====================

                FileUpload::make('foto_barang')
                    ->label('Foto Barang')
                    ->image()
                    ->directory('barang')
                    ->disk('public')
                    ->visibility('public')
                    ->fetchFileInformation(false)
                    ->default(null),

                TextInput::make('stok')
                    ->label('Stok')
                    ->numeric()
                    ->default(0),

                TextInput::make('harga_jual')
                    ->label('Harga Jual')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(null),

                TextInput::make('harga_beli')
                    ->label('Harga Beli')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(null),

                TextInput::make('lead_time')
                    ->label('Lead Time (hari)')
                    ->numeric()
                    ->default(1),

                TextInput::make('safety_stock')
                    ->label('Safety Stock')
                    ->numeric()
                    ->default(0),

                TextInput::make('reorder_point')
                    ->label('Reorder Point')
                    ->numeric()
                    ->default(0),

                // =====================
                // TAMBAHAN BARU
                // =====================
                DatePicker::make('tanggal_kadaluarsa')
                    ->label('Tanggal Kadaluarsa')
                    ->nullable()
                    ->displayFormat('d/m/Y')
                    ->native(false)
                    ->minDate(now())
                    ->helperText('Kosongkan jika barang tidak memiliki tanggal kadaluarsa.')
                    ->suffixIcon('heroicon-m-calendar'),
                // =====================

                Select::make('status_barang')
                    ->label('Status')
                    ->options([
                        'AMAN'        => 'Aman',
                        'PERLU ORDER' => 'Perlu Order',
                    ])
                    ->default('AMAN'),
            ]);
    }
}