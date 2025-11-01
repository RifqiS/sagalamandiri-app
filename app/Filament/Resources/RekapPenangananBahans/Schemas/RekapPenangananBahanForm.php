<?php

namespace App\Filament\Resources\RekapPenangananBahans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;

class RekapPenangananBahanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date_opname')
                    ->label('Tanggal Opname')
                    ->format('d-m-Y')
                    ->required(),
                TextInput::make('type_penanganan')
                    ->label('Tipe Penanganan')
                    ->placeholder('Ex : 69.00.969.69.K')
                    ->required(),
                Select::make('ruas')
                    ->label('Pilih Ruas')
                    ->options(function(){
                        // Ganti 'Ruas' dengan nama model Anda
                        return \App\Models\Ruas::query()
                            ->pluck('name_ruas', 'no_ruas');  // 'nama_ruas' adalah kolom yang akan ditampilkan, 'no_ruas' adalah value yang akan disimpan
                    })
                    ->searchable() // Menambahkan fitur pencarian
                    ->preload()    // Data dimuat sebelum select dibuka
                    ->required(),
                Textarea::make('details')
                    ->label('Detail Penanganan')
                    ->autosize()
                    ->placeholder('Ex : 69.00.969.69.K')
                    ->required(),
            ]);
    }
}
