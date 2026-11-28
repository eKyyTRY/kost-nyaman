<?php

namespace App\Filament\Actions;

use App\Models\Penghuni;
use App\Services\TenantAccount;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;
use Throwable;

final class TenantAccountAction
{
    public static function make(): Action
    {
        return Action::make('aktifkanAkunPenyewa')
            ->label(fn (Penghuni $record): string => $record->user
                ? 'Reset Akun Penyewa'
                : 'Buat Akun Penyewa')
            ->icon('heroicon-o-key')
            ->color('warning')
            ->visible(fn (Penghuni $record): bool => $record->activeContract !== null)
            ->modalHeading('Akun portal penyewa')
            ->modalDescription('Akun langsung aktif. Serahkan nomor HP dan password di bawah ini kepada penyewa.')
            ->modalSubmitActionLabel('Simpan akun')
            ->schema([
                TextInput::make('phone')
                    ->label('Nomor HP untuk login')
                    ->default(fn (Penghuni $record): ?string => $record->no_hp)
                    ->required()
                    ->tel()
                    ->maxLength(20)
                    ->regex('/^[0-9+\-\s]+$/')
                    ->validationMessages([
                        'regex' => 'Nomor HP hanya boleh berisi angka, +, -, dan spasi.',
                    ]),
                TextInput::make('password')
                    ->label('Password')
                    ->default(fn (): string => Str::password(10, symbols: false))
                    ->required()
                    ->password()
                    ->minLength(8)
                    ->maxLength(72)
                    ->revealable()
                    ->helperText('Pemilik kost menentukan password ini dan menyerahkannya ke penyewa.'),
            ])
            ->action(function (array $data, Penghuni $record): void {
                try {
                    $result = TenantAccount::activate(
                        $record,
                        $data['phone'] ?? null,
                        $data['password'] ?? null,
                    );
                } catch (Throwable $exception) {
                    Notification::make()
                        ->title('Gagal membuat akun')
                        ->body($exception->getMessage())
                        ->danger()
                        ->send();

                    return;
                }

                $lines = [
                    'Nomor HP: '.$result['user']->phone,
                    'Password: '.$result['password'],
                ];

                if ($result['login_url']) {
                    $lines[] = 'Login: '.$result['login_url'];
                }

                Notification::make()
                    ->title('Akun penyewa siap')
                    ->body(implode(' · ', $lines))
                    ->persistent()
                    ->success()
                    ->send();
            });
    }
}
