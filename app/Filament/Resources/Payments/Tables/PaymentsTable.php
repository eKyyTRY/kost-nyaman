<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use App\Models\Property;
use App\Services\PaymentProofService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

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
                TextColumn::make('bukti_bayar')
                    ->label('Bukti')
                    ->formatStateUsing(fn (?string $state): string => $state ? 'Lihat bukti' : '—')
                    ->url(fn (Payment $record): ?string => $record->bukti_bayar
                        ? Storage::disk('public')->url($record->bukti_bayar)
                        : null)
                    ->openUrlInNewTab()
                    ->color('warning')
                    ->placeholder('—'),
                TextColumn::make('proof.public_id')
                    ->label('Verifikasi')
                    ->formatStateUsing(fn ($state): string => $state ? 'Cek rantai' : '—')
                    ->url(fn (Payment $record): ?string => $record->proof
                        ? route('verifikasi.bukti', ['proof' => $record->proof->public_id])
                        : null)
                    ->openUrlInNewTab()
                    ->color('success')
                    ->placeholder('—'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'lunas' => 'success',
                        'terlambat' => 'danger',
                        'menunggu_verifikasi' => 'info',
                        'batal' => 'gray',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'belum_lunas' => 'Belum Lunas',
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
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
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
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
                    ->action(function (Payment $record): void {
                        $record->update([
                            'status' => 'lunas',
                            'tanggal_pembayaran' => now(),
                        ]);

                        if ($record->proof()->doesntExist()) {
                            app(PaymentProofService::class)->record($record->refresh(), null, auth()->id());
                        }
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
