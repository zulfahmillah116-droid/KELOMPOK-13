<?php

namespace App\Filament\Resources\PerhitunganStoks\Pages;

use App\Filament\Resources\PerhitunganStoks\PerhitunganStokResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPerhitunganStok extends EditRecord
{
    protected static string $resource = PerhitunganStokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
