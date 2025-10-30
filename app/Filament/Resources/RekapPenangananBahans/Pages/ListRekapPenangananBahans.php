<?php

namespace App\Filament\Resources\RekapPenangananBahans\Pages;

use App\Filament\Resources\RekapPenangananBahans\RekapPenangananBahanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRekapPenangananBahans extends ListRecords
{
    protected static string $resource = RekapPenangananBahanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
