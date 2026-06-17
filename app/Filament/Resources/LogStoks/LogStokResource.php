<?php
namespace App\Filament\Resources\LogStoks;
use App\Filament\Resources\LogStoks\Pages\CreateLogStok;
use App\Filament\Resources\LogStoks\Pages\EditLogStok;
use App\Filament\Resources\LogStoks\Pages\ListLogStoks;
use App\Filament\Resources\LogStoks\Schemas\LogStokForm;
use App\Filament\Resources\LogStoks\Tables\LogStoksTable;
use App\Models\LogStok;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LogStokResource extends Resource
{
     protected static ?string $model = LogStok::class;
     protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
     public static function getNavigationGroup(): ?string { return 'Inventory Management'; }
     public static function form(Schema $schema): Schema { return LogStokForm::configure($schema); }
     public static function table(Table $table): Table { return LogStoksTable::configure($table); }
     public static function getRelations(): array { return []; }
     public static function getPages(): array { return ['index' => ListLogStoks::route('/'), 'create' => CreateLogStok::route('/create'), 'edit' => EditLogStok::route('/{record}/edit')]; }
}
