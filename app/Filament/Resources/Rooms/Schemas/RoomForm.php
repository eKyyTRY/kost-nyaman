<?php

namespace App\Filament\Resources\Rooms\Schemas;

use App\Models\Property;
use App\Support\Access;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RoomForm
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
                TextInput::make('nomor_kamar')
                    ->label('Nomor Kamar')
                    ->required()
                    ->maxLength(255),
                TextInput::make('tipe')
                    ->label('Tipe Kamar')
                    ->maxLength(255),
                TextInput::make('lantai')
                    ->label('Lantai')
                    ->maxLength(50),
                TextInput::make('harga')
                    ->label('Harga Sewa')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp'),
                Textarea::make('fasilitas')
                    ->label('Fasilitas')
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'terisi' => 'Terisi',
                        'kosong' => 'Kosong',
                        'booking' => 'Booking',
                        'perbaikan' => 'Perbaikan',
                        'nonaktif' => 'Nonaktif',
                    ])
                    ->default('kosong')
                    ->required(),
            ]);
    }
}
