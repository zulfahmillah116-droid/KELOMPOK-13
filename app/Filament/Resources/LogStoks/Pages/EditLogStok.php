<?php

namespace App\Filament\Resources\LogStoks\Pages;

use App\Filament\Resources\LogStoks\LogStokResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLogStok extends EditRecord
{
    protected static string $resource = LogStokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
