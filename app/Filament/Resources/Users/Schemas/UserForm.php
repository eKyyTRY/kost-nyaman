<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama pemilik')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText('Kosongkan kalau tidak ingin mengganti password.')
                    ->maxLength(255),
                Select::make('properties')
                    ->label('Properti yang dimiliki')
                    ->relationship('properties', 'nama')
                    ->multiple()
                    ->preload()
                    ->helperText('Opsional. Pemilik juga bisa menambah properti sendiri setelah masuk.'),
            ]);
    }
}
