<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FactReceivable extends Model
{
    public $timestamps = false;

    protected $table = 'fact_receivables';

    protected $fillable = [
        'property_id',
        'period',
        'billed',
        'paid',
        'outstanding',
        'computed_at',
    ];

    protected function casts(): array
    {
        return [
            'billed' => 'decimal:2',
            'paid' => 'decimal:2',
            'outstanding' => 'decimal:2',
            'computed_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
