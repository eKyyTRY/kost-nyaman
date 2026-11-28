<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Contract;
use App\Support\Access;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('contract_id')
                    ->label('Kontrak')
                    ->options(fn () => Contract::query()
                        ->with(['penghuni', 'room'])
                        ->whereIn('property_id', Access::propertyIds())
                        ->get()
                        ->mapWithKeys(fn (Contract $contract) => [
                            $contract->id => ($contract->penghuni?->nama ?? 'Penghuni').' — '.($contract->room?->nomor_kamar ?? 'Kamar'),
                        ]))
                    ->searchable()
                    ->required(),
                TextInput::make('nomor_invoice')
                    ->label('Nomor Invoice')
                    ->maxLength(255),
                TextInput::make('periode')
                    ->label('Periode (contoh: 2026-11)')
                    ->required()
                    ->maxLength(7),
                DatePicker::make('jatuh_tempo')
                    ->label('Jatuh Tempo'),
                TextInput::make('nominal')
                    ->label('Nominal')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp'),
                TextInput::make('denda')
                    ->label('Denda')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->prefix('Rp'),
                DatePicker::make('tanggal_pembayaran')
                    ->label('Tanggal Pembayaran'),
                Select::make('metode_bayar')
                    ->label('Metode Bayar')
                    ->options([
                        'transfer' => 'Transfer Bank',
                        'cash' => 'Tunai',
                        'qris' => 'QRIS',
                        'dompet_digital' => 'Dompet Digital',
                    ]),
                TextInput::make('bukti_bayar')
                    ->label('Bukti Bayar (link/path)')
                    ->maxLength(255),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'belum_lunas' => 'Belum Lunas',
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                        'lunas' => 'Lunas',
                        'terlambat' => 'Terlambat',
                        'batal' => 'Batal',
                    ])
                    ->default('belum_lunas')
                    ->required(),
            ]);
    }
}
