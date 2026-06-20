<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'purchase_qty',
        'unit',
        'purchase_price',
        'unit_price',
    ];

    protected function casts(): array
    {
        return [
            'purchase_qty' => 'decimal:2',
            'purchase_price' => 'decimal:2',
            'unit_price' => 'decimal:4',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function recipeItems(): HasMany
    {
        return $this->hasMany(ProductIngredient::class);
    }
}
