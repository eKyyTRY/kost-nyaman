<?php

namespace App\Filament\Resources\Repairs\Schemas;

use App\Models\Complaint;
use App\Models\Room;
use App\Support\Access;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class RepairForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('complaint_id')
                    ->label('Keluhan Terkait (opsional)')
                    ->options(fn () => Complaint::query()
                        ->whereHas('room', fn ($query) => $query->whereIn('property_id', Access::propertyIds()))
                        ->orderByDesc('id')
                        ->pluck('judul', 'id'))
                    ->searchable(),
                Select::make('room_id')
                    ->label('Kamar (opsional)')
                    ->options(fn () => Room::query()
                        ->whereIn('property_id', Access::propertyIds())
                        ->orderBy('nomor_kamar')
                        ->pluck('nomor_kamar', 'id'))
                    ->searchable(),
                TextInput::make('judul')
                    ->label('Judul')
                    ->required()
                    ->maxLength(255),
                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                TextInput::make('biaya')
                    ->label('Biaya')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0),
                TextInput::make('vendor')
                    ->label('Vendor / Tukang')
                    ->maxLength(255),
                TextInput::make('bukti')
                    ->label('Bukti (link/path)')
                    ->maxLength(255),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'dikerjakan' => 'Dikerjakan',
                        'selesai' => 'Selesai',
                    ])
                    ->default('menunggu')
                    ->required(),
                DatePicker::make('tanggal')
                    ->label('Tanggal'),
            ]);
    }
}
