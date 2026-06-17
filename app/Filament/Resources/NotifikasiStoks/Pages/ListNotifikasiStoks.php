<?php

namespace App\Filament\Resources\NotifikasiStoks\Pages;

use App\Filament\Resources\NotifikasiStoks\NotifikasiStokResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNotifikasiStoks extends ListRecords
{
    protected static string $resource = NotifikasiStokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
