<?php

namespace App\Filament\Resources\Complaints\Schemas;

use App\Models\Penghuni;
use App\Models\Room;
use App\Support\Access;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ComplaintForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                TextInput::make('kategori')
                    ->label('Kategori')
                    ->maxLength(255),
                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                Select::make('prioritas')
                    ->label('Prioritas')
                    ->options([
                        'rendah' => 'Rendah',
                        'sedang' => 'Sedang',
                        'tinggi' => 'Tinggi',
                    ])
                    ->default('sedang')
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'baru' => 'Baru',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                    ])
                    ->default('baru')
                    ->required(),
                DatePicker::make('tanggal_selesai')
                    ->label('Tanggal Selesai'),
            ]);
    }
}
