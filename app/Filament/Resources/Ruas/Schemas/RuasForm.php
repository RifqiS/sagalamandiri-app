<?php

namespace App\Filament\Resources\Ruas\Schemas;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RuasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('no_ruas')
                    ->label('No Ruas')
                    ->placeholder('Ex : 69.00.969.69.K')
                    ->required(),
                TextInput::make('name_ruas')
                    ->label('Nama Ruas')
                    ->placeholder('Ex : Jalan Tol Jakarta - Cikampek (69+696)')
                    ->required(),
            ]);
    }
}
