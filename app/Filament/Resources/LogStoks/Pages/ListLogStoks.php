<?php

namespace App\Filament\Resources\LogStoks\Pages;

use App\Filament\Resources\LogStoks\LogStokResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLogStoks extends ListRecords
{
    protected static string $resource = LogStokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
