<?php

namespace App\Filament\Resources\Ruas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class RuasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_ruas')
                    ->label('No Ruas')
                    ->searchable()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('name_ruas')
                    ->label('Nama Ruas')
                    ->searchable()
                    ->sortable()
                    ->searchable()
            ])
            
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                ->color('warning')
                ->icon('heroicon-m-pencil-square')
                ->button(),
                DeleteAction::make()
                 ->icon('heroicon-m-trash')
                ->color('danger')
                ->button(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
