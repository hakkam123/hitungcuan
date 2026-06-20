<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PremiumFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_ai_quota_is_limited_to_five_uses_per_month(): void
    {
        $user = User::factory()->create();

        for ($usage = 0; $usage < 5; $usage++) {
            $this->assertTrue($user->consumeAiQuota());
        }

        $this->assertFalse($user->consumeAiQuota());
        $this->assertSame(5, $user->fresh()->ai_usage_this_month);
    }

    public function test_premium_user_can_record_a_sale_with_hpp_snapshot(): void
    {
        $user = User::factory()->create([
            'account_tier' => 'premium',
            'premium_until' => now()->addMonth(),
        ]);
        $business = $user->businesses()->create(['name' => 'Dapur Cuan']);
        $ingredient = $business->ingredients()->create([
            'name' => 'Tepung',
            'purchase_qty' => 1000,
            'unit' => 'gram',
            'purchase_price' => 12000,
            'unit_price' => 12,
        ]);
        $product = $business->products()->create([
            'name' => 'Roti',
            'desired_margin' => 40,
        ]);
        $product->recipeItems()->create([
            'ingredient_id' => $ingredient->id,
            'quantity_needed' => 500,
        ]);

        $response = $this->actingAs($user)
            ->withSession(['business_id' => $business->id])
            ->post('/sales', [
                'product_id' => $product->id,
                'quantity_sold' => 2,
                'sold_at_price' => 10000,
                'sold_at' => now()->format('Y-m-d H:i:s'),
            ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('sales_logs', [
            'business_id' => $business->id,
            'product_id' => $product->id,
            'quantity_sold' => 2,
            'total_hpp' => 12000,
        ]);
    }
}
