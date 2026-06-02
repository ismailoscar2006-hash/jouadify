<?php

namespace App\Models;

use App\Enums\FlowMaterial;
use App\Enums\FlowType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flow extends Model
{
    use HasFactory;

    protected $fillable = [
        'source',
        'destination',
        'material',
        'quantity',
        'type',
        'date',
        'zone_id',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'quantity' => 'decimal:2',
            'type' => FlowType::class,
            'material' => FlowMaterial::class,
        ];
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
}
