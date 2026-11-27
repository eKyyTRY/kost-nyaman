<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
