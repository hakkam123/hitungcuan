<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleLog extends Model
{
    use HasUuids;

    protected $table = 'sales_logs';

    protected $fillable = [
        'product_id',
        'quantity_sold',
        'sold_at_price',
        'total_hpp',
        'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'sold_at_price' => 'decimal:2',
            'total_hpp' => 'decimal:2',
            'sold_at' => 'datetime',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
