<?php
namespace App\Filament\Resources\PerhitunganStoks;
use App\Filament\Resources\PerhitunganStoks\Pages\CreatePerhitunganStok;
use App\Filament\Resources\PerhitunganStoks\Pages\EditPerhitunganStok;
use App\Filament\Resources\PerhitunganStoks\Pages\ListPerhitunganStoks;
use App\Filament\Resources\PerhitunganStoks\Schemas\PerhitunganStokForm;
use App\Filament\Resources\PerhitunganStoks\Tables\PerhitunganStoksTable;
use App\Models\PerhitunganStok;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PerhitunganStokResource extends Resource
{
     protected static ?string $model = PerhitunganStok::class;
     protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
     public static function getNavigationGroup(): ?string { return 'Laporan'; }
     public static function form(Schema $schema): Schema { return PerhitunganStokForm::configure($schema); }
     public static function table(Table $table): Table { return PerhitunganStoksTable::configure($table); }
     public static function getRelations(): array { return []; }
     public static function getPages(): array { return ['index' => ListPerhitunganStoks::route('/'), 'create' => CreatePerhitunganStok::route('/create'), 'edit' => EditPerhitunganStok::route('/{record}/edit')]; }
}
