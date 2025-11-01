<?php

namespace App\Filament\Resources\Ruas\Pages;

use App\Filament\Resources\Ruas\RuasResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRuas extends EditRecord
{
    protected static string $resource = RuasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
