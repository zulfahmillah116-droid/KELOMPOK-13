<?php

namespace App\Filament\Resources\PerhitunganStoks\Pages;

use App\Filament\Resources\PerhitunganStoks\PerhitunganStokResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPerhitunganStoks extends ListRecords
{
    protected static string $resource = PerhitunganStokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
