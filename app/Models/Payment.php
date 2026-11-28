<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payment extends Model
{
    protected $fillable = [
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
    ];

    protected function casts(): array
    {
        return [
            'jatuh_tempo' => 'date',
            'tanggal_pembayaran' => 'date',
            'nominal' => 'decimal:2',
            'denda' => 'decimal:2',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function proof(): HasOne
    {
        return $this->hasOne(PaymentProof::class)->latestOfMany();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'lunas' => 'Lunas',
            'terlambat' => 'Terlambat',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'batal' => 'Batal',
            default => 'Belum Lunas',
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'terlambat' => 'bg-red-50 text-red-700 border-red-200',
            'menunggu_verifikasi' => 'bg-amber-50 text-amber-700 border-amber-200',
            'batal' => 'bg-gray-100 text-gray-600 border-gray-200',
            default => 'bg-orange-50 text-orange-700 border-orange-200',
        };
    }

    public function total(): float
    {
        return (float) $this->nominal + (float) $this->denda;
    }
}
