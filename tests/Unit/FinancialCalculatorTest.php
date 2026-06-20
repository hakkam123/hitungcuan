<?php

namespace Tests\Unit;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductIngredient;
use App\Services\FinancialCalculator;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\TestCase;

class FinancialCalculatorTest extends TestCase
{
    public function test_it_calculates_hpp_selling_price_profit_and_bep(): void
    {
        $ingredient = new Ingredient(['unit_price' => 12]);
        $recipeItem = new ProductIngredient(['quantity_needed' => 500]);
        $recipeItem->setRelation('ingredient', $ingredient);

        $product = new Product(['desired_margin' => 40]);
        $product->setRelation('recipeItems', new Collection([$recipeItem]));

        $result = (new FinancialCalculator)->analyze($product, 1_500_000);

        $this->assertSame(6000.0, $result['hpp']);
        $this->assertSame(10000.0, $result['selling_price']);
        $this->assertSame(4000.0, $result['profit']);
        $this->assertSame(375, $result['bep_units']);
    }

    public function test_it_returns_empty_analysis_when_recipe_has_no_cost(): void
    {
        $product = new Product(['desired_margin' => 40]);
        $product->setRelation('recipeItems', new Collection);

        $result = (new FinancialCalculator)->analyze($product, 1_500_000);

        $this->assertSame(0, $result['hpp']);
        $this->assertNull($result['bep_units']);
    }
}
