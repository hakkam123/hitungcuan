<?php

namespace Tests\Feature;

use App\Models\ProductIngredient;
use App\Models\User;
use Database\Seeders\DemoPremiumSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoPremiumSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_premium_seeder_is_idempotent(): void
    {
        $this->seed(DemoPremiumSeeder::class);
        $this->seed(DemoPremiumSeeder::class);

        $user = User::query()
            ->where('email', 'admin@hitungcuan.test')
            ->firstOrFail();
        $business = $user->businesses()->firstOrFail();

        $this->assertTrue($user->isPremium());
        $this->assertSame(1, User::query()->where('email', $user->email)->count());
        $this->assertSame(4, $business->fixedCosts()->count());
        $this->assertSame(9, $business->ingredients()->count());
        $this->assertSame(3, $business->products()->count());
        $this->assertSame(11, ProductIngredient::query()
            ->whereIn('product_id', $business->products()->pluck('id'))
            ->count());
        $this->assertSame(9, $business->salesLogs()->count());
    }
}
