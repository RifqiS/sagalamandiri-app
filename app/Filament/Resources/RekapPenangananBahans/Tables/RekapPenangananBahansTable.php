<?php

namespace App\Filament\Resources\RekapPenangananBahans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class RekapPenangananBahansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
                TextColumn::make('date_opname')
                    ->label('Tanggal Opname')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type_penanganan')
                    ->label('Jenis Penanganan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ruas')
                    ->label('Lokasi Penanganan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('details')
                    ->label('Detail Penanganan')
                    ->searchable()
                    ->sortable(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
