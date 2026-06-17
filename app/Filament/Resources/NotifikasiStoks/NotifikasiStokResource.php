<?php
namespace App\Filament\Resources\NotifikasiStoks;
use App\Filament\Resources\NotifikasiStoks\Pages\CreateNotifikasiStok;
use App\Filament\Resources\NotifikasiStoks\Pages\EditNotifikasiStok;
use App\Filament\Resources\NotifikasiStoks\Pages\ListNotifikasiStoks;
use App\Filament\Resources\NotifikasiStoks\Schemas\NotifikasiStokForm;
use App\Filament\Resources\NotifikasiStoks\Tables\NotifikasiStoksTable;
use App\Models\NotifikasiStok;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NotifikasiStokResource extends Resource
{
     protected static ?string $model = NotifikasiStok::class;
     protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
     public static function getNavigationGroup(): ?string { return 'Notifikasi'; }
     public static function form(Schema $schema): Schema { return NotifikasiStokForm::configure($schema); }
     public static function table(Table $table): Table { return NotifikasiStoksTable::configure($table); }
     public static function getRelations(): array { return []; }
     public static function getPages(): array { return ['index' => ListNotifikasiStoks::route('/'), 'create' => CreateNotifikasiStok::route('/create'), 'edit' => EditNotifikasiStok::route('/{record}/edit')]; }
}
