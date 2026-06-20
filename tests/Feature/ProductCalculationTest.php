<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCalculationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_a_product_from_owned_ingredients(): void
    {
        $user = User::factory()->create();
        $business = $user->businesses()->create(['name' => 'Dapur Cuan']);
        $ingredient = $business->ingredients()->create([
            'name' => 'Tepung',
            'purchase_qty' => 1000,
            'unit' => 'gram',
            'purchase_price' => 12000,
            'unit_price' => 12,
        ]);

        $response = $this->actingAs($user)
            ->withSession(['business_id' => $business->id])
            ->post('/products', [
                'name' => 'Roti',
                'desired_margin' => 40,
                'recipe' => [[
                    'ingredient_id' => $ingredient->id,
                    'quantity_needed' => 500,
                ]],
            ]);

        $product = $business->products()->first();
        $response->assertRedirect("/products/{$product->id}");
        $this->assertDatabaseHas('product_ingredients', [
            'product_id' => $product->id,
            'ingredient_id' => $ingredient->id,
        ]);
    }
}
