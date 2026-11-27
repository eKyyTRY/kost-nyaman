<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Facility extends Model
{
    protected $fillable = [
        'property_id',
        'nama',
        'tipe',
        'jumlah',
        'status',
        'keterangan',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
