<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FactRevenue extends Model
{
    public $timestamps = false;

    protected $table = 'fact_revenue';

    protected $fillable = [
        'property_id',
        'period',
        'revenue',
        'expenses',
        'profit',
        'computed_at',
    ];

    protected function casts(): array
    {
        return [
            'revenue' => 'decimal:2',
            'expenses' => 'decimal:2',
            'profit' => 'decimal:2',
            'computed_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
