<?php

namespace App\Observers;

use App\Models\Payment;
use App\Services\AuditLogger;

class PaymentObserver
{
    public function created(Payment $payment): void
    {
        AuditLogger::record(
            'created',
            'payment',
            'Tagihan '.($payment->nomor_invoice ?? '#'.$payment->id).' dibuat',
            $payment,
            null,
            $this->snapshot($payment),
        );
    }

    public function updated(Payment $payment): void
    {
        $changes = collect($payment->getChanges())->except(['updated_at'])->all();

        if ($changes === []) {
            return;
        }

        $before = collect($payment->getOriginal())->only(array_keys($changes))->all();

        AuditLogger::record(
            'updated',
            'payment',
            'Tagihan '.($payment->nomor_invoice ?? '#'.$payment->id).' diperbarui',
            $payment,
            $before,
            $changes,
        );
    }

    public function deleted(Payment $payment): void
    {
        AuditLogger::record(
            'deleted',
            'payment',
            'Tagihan '.($payment->nomor_invoice ?? '#'.$payment->id).' dihapus',
            $payment,
            $this->snapshot($payment),
            null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function snapshot(Payment $payment): array
    {
        return $payment->only([
            'contract_id',
            'nomor_invoice',
            'periode',
            'jatuh_tempo',
            'nominal',
            'denda',
            'tanggal_pembayaran',
            'metode_bayar',
            'bukti_bayar',
            'status',
        ]);
    }
}
