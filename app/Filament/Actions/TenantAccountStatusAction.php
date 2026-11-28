<?php

namespace App\Filament\Actions;

use App\Models\Penghuni;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

final class TenantAccountStatusAction
{
    public static function make(): Action
    {
        return Action::make('statusAkunPenyewa')
            ->label(fn (Penghuni $record): string => $record->user?->is_active === false
                ? 'Aktifkan Kembali Akun'
                : 'Nonaktifkan Akun')
            ->icon('heroicon-o-no-symbol')
            ->color('danger')
            ->visible(fn (Penghuni $record): bool => $record->user !== null)
            ->requiresConfirmation()
            ->modalHeading('Status akun portal penyewa')
            ->modalDescription('Akun yang dinonaktifkan tidak bisa login, tetapi riwayat pembayaran dan keluhan tetap tersimpan.')
            ->action(function (Penghuni $record): void {
                $user = $record->user;

                if ($user === null) {
                    return;
                }

                $user->forceFill(['is_active' => $user->is_active === false])->save();

                Notification::make()
                    ->title($user->is_active ? 'Akun penyewa diaktifkan' : 'Akun penyewa dinonaktifkan')
                    ->success()
                    ->send();
            });
    }
}
