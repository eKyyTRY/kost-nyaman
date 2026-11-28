<?php

namespace App\Filament\Actions;

use App\Models\Penghuni;
use App\Models\Property;
use App\Services\TenantAccount;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;

final class TenantLoginLinkAction
{
    public static function make(): Action
    {
        return Action::make('linkLoginPenyewa')
            ->label('Link Login')
            ->icon('heroicon-o-link')
            ->color('gray')
            ->modalHeading('Link login penyewa')
            ->modalDescription('Bagikan tautan ini ke penyewa. Tautan yang sama berlaku untuk semua penghuni di properti ini.')
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Tutup')
            ->schema([
                TextInput::make('login_url')
                    ->label('Tautan login')
                    ->default(fn ($record) => self::urlFor($record))
                    ->readOnly()
                    ->copyable(),
            ])
            ->visible(fn ($record = null): bool => $record !== null && self::urlFor($record) !== null);
    }

    public static function urlFor(Property|Penghuni $record): ?string
    {
        if ($record instanceof Property) {
            return $record->slug
                ? route('penyewa.login', ['property' => $record->slug])
                : null;
        }

        return TenantAccount::loginUrl($record);
    }
}
