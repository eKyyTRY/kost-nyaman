<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FactOccupancy extends Model
{
    public $timestamps = false;

    protected $table = 'fact_occupancy';

    protected $fillable = [
        'property_id',
        'period',
        'rooms_total',
        'rooms_occupied',
        'occupancy_rate',
        'computed_at',
    ];

    protected function casts(): array
    {
        return [
            'occupancy_rate' => 'decimal:2',
            'computed_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
