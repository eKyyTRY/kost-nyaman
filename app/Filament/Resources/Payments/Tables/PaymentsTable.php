<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use App\Models\Property;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('periode', 'desc')
            ->columns([
                TextColumn::make('contract.penghuni.nama')
                    ->label('Penghuni')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contract.room.nomor_kamar')
                    ->label('Kamar')
                    ->searchable(),
                TextColumn::make('nomor_invoice')
                    ->label('Invoice')
                    ->searchable()
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('periode')
                    ->label('Periode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jatuh_tempo')
                    ->label('Jatuh Tempo')
                    ->date('d M Y')
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('nominal')
                    ->label('Nominal')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'lunas' => 'success',
                        'terlambat' => 'danger',
                        'batal' => 'gray',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'belum_lunas' => 'Belum Lunas',
                        'lunas' => 'Lunas',
                        'terlambat' => 'Terlambat',
                        'batal' => 'Batal',
                        default => $state,
                    })
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pembayaran')
                    ->options([
                        'belum_lunas' => 'Belum Lunas',
                        'lunas' => 'Lunas',
                        'terlambat' => 'Terlambat',
                        'batal' => 'Batal',
                    ]),
                SelectFilter::make('property_id')
                    ->label('Properti')
                    ->options(Property::query()->pluck('nama', 'id'))
                    ->query(fn ($query, array $data) => $query->when(
                        $data['value'] ?? null,
                        fn ($query, $propertyId) => $query->whereHas(
                            'contract',
                            fn ($query) => $query->where('property_id', $propertyId),
                        ),
                    )),
            ])
            ->recordActions([
                Action::make('tandaiLunas')
                    ->label('Tandai Lunas')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Payment $record): bool => $record->status !== 'lunas')
                    ->action(fn (Payment $record) => $record->update([
                        'status' => 'lunas',
                        'tanggal_pembayaran' => now(),
                    ])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
