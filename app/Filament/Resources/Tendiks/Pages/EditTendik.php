<?php

namespace App\Filament\Resources\Tendiks\Pages;

use App\Filament\Resources\Tendiks\TendikResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTendik extends EditRecord
{
    protected static string $resource = TendikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}