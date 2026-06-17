<?php

namespace App\Filament\Resources\NotifikasiStoks\Pages;

use App\Filament\Resources\NotifikasiStoks\NotifikasiStokResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNotifikasiStok extends EditRecord
{
    protected static string $resource = NotifikasiStokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
