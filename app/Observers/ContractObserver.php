<?php

namespace App\Observers;

use App\Models\Contract;
use App\Services\AuditLogger;

class ContractObserver
{
    public function created(Contract $contract): void
    {
        AuditLogger::record(
            'created',
            'contract',
            "Kontrak #{$contract->id} dibuat",
            $contract,
            null,
            $this->snapshot($contract),
        );
    }

    public function updated(Contract $contract): void
    {
        $changes = collect($contract->getChanges())->except(['updated_at'])->all();

        if ($changes === []) {
            return;
        }

        $before = collect($contract->getOriginal())->only(array_keys($changes))->all();

        AuditLogger::record(
            'updated',
            'contract',
            "Kontrak #{$contract->id} diperbarui",
            $contract,
            $before,
            $changes,
        );
    }

    public function deleted(Contract $contract): void
    {
        AuditLogger::record(
            'deleted',
            'contract',
            "Kontrak #{$contract->id} dihapus",
            $contract,
            $this->snapshot($contract),
            null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function snapshot(Contract $contract): array
    {
        return $contract->only([
            'property_id',
            'room_id',
            'penghuni_id',
            'tanggal_mulai',
            'tanggal_selesai',
            'harga_sewa',
            'deposit',
            'status',
        ]);
    }
}
