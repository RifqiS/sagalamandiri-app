<?php

namespace App\Filament\Resources\RekapPenangananBahans\Pages;

use App\Filament\Resources\RekapPenangananBahans\RekapPenangananBahanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRekapPenangananBahan extends EditRecord
{
    protected static string $resource = RekapPenangananBahanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
