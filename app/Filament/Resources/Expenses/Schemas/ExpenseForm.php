<?php

namespace App\Filament\Resources\Expenses\Schemas;

use App\Models\Property;
use App\Support\Access;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExpenseForm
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
                Select::make('kategori')
                    ->label('Kategori')
                    ->options([
                        'listrik' => 'Listrik',
                        'air' => 'Air',
                        'internet' => 'Internet',
                        'kebersihan' => 'Kebersihan',
                        'perbaikan' => 'Perbaikan',
                        'perawatan' => 'Perawatan',
                        'lainnya' => 'Lainnya',
                    ])
                    ->required(),
                TextInput::make('nominal')
                    ->label('Nominal')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                DatePicker::make('tanggal')
                    ->label('Tanggal')
                    ->required(),
                TextInput::make('vendor')
                    ->label('Vendor / Pihak')
                    ->maxLength(255),
                TextInput::make('bukti')
                    ->label('Bukti (link/path)')
                    ->maxLength(255),
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->columnSpanFull(),
            ]);
    }
}
