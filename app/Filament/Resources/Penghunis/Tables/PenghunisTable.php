<?php

namespace App\Filament\Resources\Penghunis\Tables;

use App\Models\Property;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PenghunisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('no_hp')
                    ->label('No HP')
                    ->searchable(),
                TextColumn::make('activeContract.room.nomor_kamar')
                    ->label('Kamar')
                    ->placeholder('—'),
                TextColumn::make('activeContract.tanggal_mulai')
                    ->label('Mulai Sewa')
                    ->date('d M Y')
                    ->placeholder('—'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'calon' => 'info',
                        'blacklist' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'calon' => 'Calon Penghuni',
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                        'blacklist' => 'Blacklist',
                        default => $state,
                    })
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Penghuni')
                    ->options([
                        'calon' => 'Calon Penghuni',
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                        'blacklist' => 'Blacklist',
                    ]),
                SelectFilter::make('property_id')
                    ->label('Properti')
                    ->options(Property::query()->pluck('nama', 'id'))
                    ->query(fn ($query, array $data) => $query->when(
                        $data['value'] ?? null,
                        fn ($query, $propertyId) => $query->whereHas(
                            'activeContract',
                            fn ($query) => $query->where('property_id', $propertyId),
                        ),
                    )),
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
