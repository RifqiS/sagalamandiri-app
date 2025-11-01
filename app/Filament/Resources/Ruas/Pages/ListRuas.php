<?php

namespace App\Filament\Resources\Ruas\Pages;

use App\Filament\Resources\Ruas\RuasResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRuas extends ListRecords
{
    protected static string $resource = RuasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
