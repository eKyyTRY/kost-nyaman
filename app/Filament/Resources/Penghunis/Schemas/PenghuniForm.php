<?php

namespace App\Filament\Resources\Penghunis\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PenghuniForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                TextInput::make('nik')
                    ->label('NIK')
                    ->maxLength(32),
                TextInput::make('no_hp')
                    ->label('Nomor HP')
                    ->required()
                    ->tel()
                    ->maxLength(20)
                    ->regex('/^[0-9+\-\s]+$/')
                    ->validationMessages([
                        'regex' => 'Nomor HP hanya boleh berisi angka, +, -, dan spasi.',
                    ]),
                TextInput::make('kontak_darurat')
                    ->label('Kontak Darurat')
                    ->tel()
                    ->maxLength(20),
                Textarea::make('alamat')
                    ->label('Alamat')
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'calon' => 'Calon Penghuni',
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                        'blacklist' => 'Blacklist',
                    ])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
