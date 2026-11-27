<?php

namespace App\Filament\Resources\Rooms\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RoomsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('nomor_kamar')
            ->columns([
                TextColumn::make('property.nama')
                    ->label('Properti')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nomor_kamar')
                    ->label('Nomor Kamar')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tipe')
                    ->label('Tipe')
                    ->searchable()
                    ->placeholder('—'),
                TextColumn::make('harga')
                    ->label('Harga')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'terisi' => 'success',
                        'booking' => 'warning',
                        'perbaikan' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'terisi' => 'Terisi',
                        'kosong' => 'Kosong',
                        'booking' => 'Booking',
                        'perbaikan' => 'Perbaikan',
                        'nonaktif' => 'Nonaktif',
                        default => $state,
                    })
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('property_id')
                    ->label('Properti')
                    ->relationship('property', 'nama'),
                SelectFilter::make('status')
                    ->label('Status Kamar')
                    ->options([
                        'terisi' => 'Terisi',
                        'kosong' => 'Kosong',
                        'booking' => 'Booking',
                        'perbaikan' => 'Perbaikan',
                        'nonaktif' => 'Nonaktif',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
