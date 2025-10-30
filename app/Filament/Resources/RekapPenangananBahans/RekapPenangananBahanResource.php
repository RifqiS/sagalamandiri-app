<?php

namespace App\Filament\Resources\RekapPenangananBahans;

use App\Filament\Resources\RekapPenangananBahans\Pages\CreateRekapPenangananBahan;
use App\Filament\Resources\RekapPenangananBahans\Pages\EditRekapPenangananBahan;
use App\Filament\Resources\RekapPenangananBahans\Pages\ListRekapPenangananBahans;
use App\Filament\Resources\RekapPenangananBahans\Schemas\RekapPenangananBahanForm;
use App\Filament\Resources\RekapPenangananBahans\Tables\RekapPenangananBahansTable;
use App\Models\RekapPenangananBahan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RekapPenangananBahanResource extends Resource
{
    protected static ?string $model = RekapPenangananBahan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Data Penanganan Bahan';

    public static function form(Schema $schema): Schema
    {
        return RekapPenangananBahanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RekapPenangananBahansTable::configure($table);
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
            'index' => ListRekapPenangananBahans::route('/'),
            'create' => CreateRekapPenangananBahan::route('/create'),
            'edit' => EditRekapPenangananBahan::route('/{record}/edit'),
        ];
    }
}
