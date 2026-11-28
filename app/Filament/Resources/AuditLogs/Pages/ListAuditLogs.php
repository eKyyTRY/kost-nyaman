<?php

namespace App\Filament\Resources\AuditLogs\Pages;

use App\Filament\Resources\AuditLogs\AuditLogResource;
use App\Services\AuditLogger;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListAuditLogs extends ListRecords
{
    protected static string $resource = AuditLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('verifikasiRantai')
                ->label('Verifikasi Rantai')
                ->icon('heroicon-o-shield-check')
                ->color('success')
                ->action(function (): void {
                    $result = AuditLogger::verifyChain();

                    if ($result['broken'] === []) {
                        Notification::make()
                            ->title('Rantai audit utuh')
                            ->body("{$result['checked']} entri diperiksa, tidak ada perubahan diam-diam.")
                            ->success()
                            ->send();

                        return;
                    }

                    Notification::make()
                        ->title('Rantai audit rusak')
                        ->body('Entri mencurigakan: #'.implode(', #', $result['broken']))
                        ->danger()
                        ->persistent()
                        ->send();
                }),
        ];
    }
}
