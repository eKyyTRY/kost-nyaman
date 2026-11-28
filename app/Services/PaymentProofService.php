<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentProof;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class PaymentProofService
{
    /**
     * Catat bukti pembayaran ke rantai hash.
     */
    public function record(Payment $payment, ?string $filePath, ?int $recordedBy = null): PaymentProof
    {
        $payment->loadMissing('contract');

        $publicId = (string) Str::uuid();
        $fileHash = $filePath !== null
            ? hash_file('sha256', Storage::disk('public')->path($filePath))
            : hash('sha256', 'tanpa-file|'.$payment->id.'|'.$payment->periode.'|'.$payment->nominal);

        $previous = PaymentProof::query()->latest('id')->value('hash_self');
        $createdAt = now();

        $payload = [
            'payment_id' => $payment->id,
            'public_id' => $publicId,
            'file_path' => $filePath,
            'file_hash' => $fileHash,
            'amount' => (string) $payment->nominal,
            'method' => $payment->metode_bayar,
            'paid_at' => $payment->tanggal_pembayaran?->toDateString(),
            'recorded_by' => $recordedBy,
            'created_at' => $createdAt->toDateTimeString(),
        ];

        $payload['hash_prev'] = $previous;
        $payload['hash_self'] = self::hash($payload, $previous);

        return PaymentProof::create($payload);
    }

    /**
     * @return array{file_ok: bool|null, chain_ok: bool, prev_ok: bool, expected_hash: string}
     */
    public function verify(PaymentProof $proof): array
    {
        $fileOk = null;

        if ($proof->file_path !== null) {
            $path = Storage::disk('public')->path($proof->file_path);
            $fileOk = is_file($path)
                && hash_equals($proof->file_hash, (string) hash_file('sha256', $path));
        }

        $expected = self::hash(self::payloadFrom($proof), $proof->hash_prev);
        $previous = PaymentProof::query()
            ->where('id', '<', $proof->id)
            ->orderByDesc('id')
            ->value('hash_self');

        return [
            'file_ok' => $fileOk,
            'chain_ok' => hash_equals($expected, (string) $proof->hash_self),
            'prev_ok' => $proof->hash_prev === $previous,
            'expected_hash' => $expected,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function payloadFrom(PaymentProof $proof): array
    {
        return [
            'payment_id' => $proof->payment_id,
            'public_id' => $proof->public_id,
            'file_path' => $proof->file_path,
            'file_hash' => $proof->file_hash,
            'amount' => (string) $proof->amount,
            'method' => $proof->method,
            'paid_at' => $proof->paid_at?->toDateString(),
            'recorded_by' => $proof->recorded_by,
            'created_at' => $proof->created_at?->toDateTimeString(),
        ];
    }

    private static function hash(array $payload, ?string $previous): string
    {
        $content = [
            'payment_id' => $payload['payment_id'],
            'public_id' => $payload['public_id'],
            'file_path' => $payload['file_path'],
            'file_hash' => $payload['file_hash'],
            'amount' => $payload['amount'],
            'method' => $payload['method'],
            'paid_at' => $payload['paid_at'],
            'recorded_by' => $payload['recorded_by'],
            'created_at' => $payload['created_at'],
        ];

        return hash('sha256', (string) json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).($previous ?? ''));
    }
}
