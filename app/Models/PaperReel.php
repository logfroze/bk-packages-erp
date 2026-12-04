<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaperReel extends Model
{
    protected $fillable = [
        'reel_number',
        'raw_material_id',
        'supplier_id',
        'supplier_name',
        'supplier_city',
        'vehicle_number',
        'paper_grade',
        'deckle_size_inches',
        'initial_weight_kg',
        'remaining_weight_kg',
        'received_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'deckle_size_inches' => 'decimal:1',
        'initial_weight_kg' => 'decimal:2',
        'remaining_weight_kg' => 'decimal:2',
        'received_date' => 'date',
    ];

    public static function availableDeckleSizes(): array
    {
        $sizes = [];
        for ($i = 10.0; $i <= 50.0; $i += 0.5) {
            $sizes[] = number_format($i, 1);
        }
        return $sizes;
    }

    public function getEffectiveSupplierAttribute(): string
    {
        $name = $this->supplier_name ?: ($this->supplier?->name ?? 'Direct Mill');
        if ($this->supplier_city) {
            return $name . ' (' . $this->supplier_city . ')';
        }
        return $name;
    }

    public function getGradeShortCodeAttribute(): string
    {
        return match ($this->paper_grade) {
            'TESTLINER' => 'TL',
            'SUPER_FLUTING' => 'SF',
            'CMP_ULTRA' => 'CMP',
            default => 'RL',
        };
    }

    public static function availablePaperGrades(): array
    {
        return [
            'TESTLINER' => 'Testliner (TL)',
            'SUPER_FLUTING' => 'Super Fluting (SF)',
            'CMP_ULTRA' => 'CMP Ultra',
        ];
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Party::class, 'supplier_id');
    }
}
