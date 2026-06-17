<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KategoriResource\Pages;
use App\Models\Kategori;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Support\Enums\FontWeight;
use UnitEnum;

class KategoriResource extends Resource
{
    protected static ?string $model = Kategori::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Card::make()
                    ->schema([
                        TextInput::make('nama_kategori')
                            ->label('Nama Kategori')
                            ->required()
                            ->maxLength(100),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. ID KATEGORI (DIBUAT SLIM/SEMPIT AGAR TIDAK MAKAN TEMPAT)
                TextColumn::make('kategori_id')
                    ->label('ID')
                    ->sortable()
                    ->alignCenter()
                    ->grow(false) // Mencegah kolom ini melebar paksa
                    ->color('gray.500'),

                // 2. NAMA KATEGORI (DIBUAT MELEBAR DAN MENONJOL)
                TextColumn::make('nama_kategori')
                    ->label('Nama Kategori Sembako')
                    ->weight(FontWeight::Bold)
                    ->color('primary')
                    ->icon('heroicon-s-tag') 
                    ->iconColor('primary')
                    ->searchable()
                    ->sortable()
                    ->grow(true), // Memaksa kolom ini mengambil sisa ruang agar tabel penuh

                // 3. DESKRIPSI (DIBUAT LEBIH PANJANG DAN MELEBAR)
                TextColumn::make('deskripsi')
                    ->label('Keterangan / Deskripsi Kategori')
                    ->color('gray.600')
                    ->wrap() // Menghapus limit agar teks memanjang rapi mengisi ruang
                    ->searchable(),

                // 4. TOTAL ITEM (DIBUAT LEBIH TEGAS DENGAN UNIT TEKS DI DALAM BADGE)
                TextColumn::make('barang_count')
                    ->label('Kuantitas Produk')
                    ->counts('barang') 
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => "${state} Varian") // Menambah teks 'Varian' agar badge lebih panjang & padat
                    ->color(fn (string $state): string => $state == '0' ? 'gray' : 'info') // Warna abu-abu jika masih kosong
                    ->alignCenter()
                    ->sortable(),
            ])
            ->striped() 
            ->defaultSort('kategori_id', 'asc'); 
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKategoris::route('/'),
            'create' => Pages\CreateKategori::route('/create'),
            'edit' => Pages\EditKategori::route('/{record}/edit'),
        ];
    }
}
