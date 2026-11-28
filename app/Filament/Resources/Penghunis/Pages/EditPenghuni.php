<?php

namespace App\Filament\Resources\Penghunis\Pages;

use App\Filament\Actions\TenantAccountAction;
use App\Filament\Actions\TenantAccountStatusAction;
use App\Filament\Actions\TenantLoginLinkAction;
use App\Filament\Resources\Penghunis\PenghuniResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPenghuni extends EditRecord
{
    protected static string $resource = PenghuniResource::class;

    protected function getHeaderActions(): array
    {
        return [
            TenantAccountAction::make(),
            TenantAccountStatusAction::make(),
            TenantLoginLinkAction::make(),
            DeleteAction::make(),
        ];
    }
}
