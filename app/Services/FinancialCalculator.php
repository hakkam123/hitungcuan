<?php

namespace App\Services;

use App\Models\Product;

class FinancialCalculator
{
    /**
     * @return array{hpp: float, selling_price: float, profit: float, bep_units: int|null}
     */
    public function analyze(Product $product, float $totalFixedCosts): array
    {
        $hpp = $product->recipeItems->sum(
            fn ($item) => (float) $item->quantity_needed * (float) $item->ingredient->unit_price
        );

        if ($hpp <= 0) {
            return [
                'hpp' => 0,
                'selling_price' => 0,
                'profit' => 0,
                'bep_units' => null,
            ];
        }

        $sellingPrice = $hpp / (1 - ((float) $product->desired_margin / 100));
        $profit = $sellingPrice - $hpp;

        return [
            'hpp' => round($hpp, 2),
            'selling_price' => round($sellingPrice, 2),
            'profit' => round($profit, 2),
            'bep_units' => $profit > 0 ? (int) ceil($totalFixedCosts / $profit) : null,
        ];
    }
}
