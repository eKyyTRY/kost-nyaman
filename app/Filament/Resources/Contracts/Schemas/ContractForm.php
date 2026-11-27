<?php

namespace App\Filament\Resources\Contracts\Schemas;

use App\Models\Contract;
use App\Models\Penghuni;
use App\Models\Property;
use App\Models\Room;
use App\Support\Access;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ContractForm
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
                    ->required()
                    ->live(),
                Select::make('room_id')
                    ->label('Kamar')
                    ->options(fn (Get $get, ?Contract $record) => Room::query()
                        ->whereIn('property_id', Access::propertyIds())
                        ->when($get('property_id'), fn ($query, $propertyId) => $query->where('property_id', $propertyId))
                        ->whereDoesntHave('contracts', fn ($query) => $query
                            ->where('status', 'aktif')
                            ->when($record, fn ($query) => $query->whereKeyNot($record->getKey())))
                        ->orderBy('nomor_kamar')
                        ->pluck('nomor_kamar', 'id'))
                    ->searchable()
                    ->required(),
                Select::make('penghuni_id')
                    ->label('Penghuni')
                    ->options(fn () => Penghuni::query()
                        ->where(fn ($query) => $query
                            ->whereDoesntHave('contracts')
                            ->orWhereHas('contracts', fn ($query) => $query->whereIn('property_id', Access::propertyIds())))
                        ->orderBy('nama')
                        ->pluck('nama', 'id'))
                    ->searchable()
                    ->required(),
                DatePicker::make('tanggal_mulai')
                    ->label('Tanggal Mulai')
                    ->required()
                    ->default(now()),
                DatePicker::make('tanggal_selesai')
                    ->label('Tanggal Selesai'),
                TextInput::make('harga_sewa')
                    ->label('Harga Sewa')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp'),
                TextInput::make('deposit')
                    ->label('Deposit')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->prefix('Rp'),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'selesai' => 'Selesai',
                        'batal' => 'Batal',
                    ])
                    ->default('aktif')
                    ->required(),
                Textarea::make('catatan')
                    ->label('Catatan')
                    ->columnSpanFull(),
            ]);
    }
}
