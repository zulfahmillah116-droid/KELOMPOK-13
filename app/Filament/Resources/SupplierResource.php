<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SupplierResource\Pages;
use App\Models\Supplier;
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

class SupplierResource extends Resource
{
    protected static ?string $model = Supplier::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-truck';

    protected static string|UnitEnum|null $navigationGroup = 'Inventory Management';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Card::make()
                    ->schema([
                        TextInput::make('nama_supplier')
                            ->label('Nama Supplier')
                            ->required()
                            ->maxLength(100),
                        Textarea::make('alamat')
                            ->label('Alamat'),
                        TextInput::make('telepon')
                            ->label('Telepon')
                            ->maxLength(20),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(100),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // 1. ID SUPPLIER (DIKUNCI SLIM)
                TextColumn::make('supplier_id')
                    ->label('ID')
                    ->sortable()
                    ->alignCenter()
                    ->grow(false)
                    ->color('gray.500'),

                // 2. NAMA SUPPLIER (TEBAL & BIRU UTAMA)
                TextColumn::make('nama_supplier')
                    ->label('Mitra Distributor / Supplier')
                    ->weight(FontWeight::Bold)
                    ->color('primary') 
                    ->icon('heroicon-s-building-office-2') 
                    ->iconColor('primary')
                    ->searchable()
                    ->sortable()
                    ->grow(false), // Dikunci agar ukurannya proporsional

                // 3. AMUNISI BARU: MEMUNCULKAN KOLOM ALAMAT DI TENGAH AGAR TABEL PENUH
                TextColumn::make('alamat')
                    ->label('Alamat Kantor/Gudang')
                    ->color('gray.600')
                    ->wrap() // Otomatis turun ke bawah jika teks alamat panjang agar baris rapi
                    ->searchable()
                    ->grow(true), // KUNCI UTAMA: Kolom ini yang dipaksa melar menghabiskan ruang kosong di tengah

                // 4. TELEPON (DIPAKSA RATA KIRI MENDIDIK KE TENGAH)
                TextColumn::make('telepon')
                    ->label('No. Kontak')
                    ->icon('heroicon-s-phone')
                    ->iconColor('gray')
                    ->color('gray.700')
                    ->weight(FontWeight::Medium)
                    ->alignLeft() // MEMAKSA teks merapat ke kiri (tidak kabur ke sudut kanan)
                    ->copyable() 
                    ->copyMessage('Nomor telepon supplier berhasil disalin')
                    ->searchable()
                    ->sortable()
                    ->grow(false),

                // 5. EMAIL (DIPAKSA RATA KIRI AGAR SIMETRIS)
                TextColumn::make('email')
                    ->label('Alamat Korespondensi')
                    ->icon('heroicon-s-envelope')
                    ->iconColor('info')
                    ->badge() 
                    ->color('info')
                    ->alignLeft() // MEMAKSA badge merapat ke kiri mendekati kolom nomor telepon
                    ->searchable()
                    ->sortable()
                    ->grow(false),
            ])
            ->striped() // Efek baris zebra selang-seling abu-abu tipis agar padat terisi
            ->defaultSort('supplier_id', 'asc'); // Urutkan default dari ID terkecil
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuppliers::route('/'),
            'create' => Pages\CreateSupplier::route('/create'),
            'edit' => Pages\EditSupplier::route('/{record}/edit'),
        ];
    }
}
