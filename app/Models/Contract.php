<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    protected $fillable = [
        'property_id',
        'room_id',
        'penghuni_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'harga_sewa',
        'deposit',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'harga_sewa' => 'decimal:2',
            'deposit' => 'decimal:2',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    protected static function booted(): void
    {
        static::saved(function (Contract $contract): void {
            if ($contract->status === 'aktif') {
                $contract->room()->update(['status' => 'terisi']);

                return;
            }

            if ($contract->wasChanged('status')) {
                $contract->room()->update(['status' => 'kosong']);
            }
        });

        static::deleted(function (Contract $contract): void {
            $contract->room()->update(['status' => 'kosong']);
        });
    }
}
