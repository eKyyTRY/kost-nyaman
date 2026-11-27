<?php

namespace App\Filament\Resources\Facilities\Schemas;

use App\Models\Property;
use App\Support\Access;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FacilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('property_id')
                    ->label('Properti')
                    ->options(fn () => Property::query()
                        ->whereIn('id', Access::propertyIds())
                        ->pluck('nama', 'id'))
                    ->searchable()
                    ->required(),
                TextInput::make('nama')
                    ->label('Nama Fasilitas')
                    ->required()
                    ->maxLength(255),
                Select::make('tipe')
                    ->label('Tipe')
                    ->options([
                        'kamar' => 'Fasilitas Kamar',
                        'umum' => 'Fasilitas Umum',
                    ])
                    ->required(),
                TextInput::make('jumlah')
                    ->label('Jumlah')
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'rusak' => 'Rusak',
                    ])
                    ->default('aktif')
                    ->required(),
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->columnSpanFull(),
            ]);
    }
}
