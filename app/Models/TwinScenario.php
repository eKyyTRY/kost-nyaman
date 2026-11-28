<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TwinScenario extends Model
{
    protected $fillable = [
        'property_id',
        'created_by',
        'name',
        'assumptions',
        'results',
    ];

    protected function casts(): array
    {
        return [
            'assumptions' => 'array',
            'results' => 'array',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
