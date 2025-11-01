<?php

namespace App\Filament\Resources\Ruas;

use App\Filament\Resources\Ruas\Pages\CreateRuas;
use App\Filament\Resources\Ruas\Pages\EditRuas;
use App\Filament\Resources\Ruas\Pages\ListRuas;
use App\Filament\Resources\Ruas\Schemas\RuasForm;
use App\Filament\Resources\Ruas\Tables\RuasTable;
use App\Models\Ruas;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RuasResource extends Resource
{
    protected static ?string $model = Ruas::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Daftar Ruas';

    public static function form(Schema $schema): Schema
    {
        return RuasForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RuasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRuas::route('/'),
            'create' => CreateRuas::route('/create'),
            'edit' => EditRuas::route('/{record}/edit'),
        ];
    }
}
