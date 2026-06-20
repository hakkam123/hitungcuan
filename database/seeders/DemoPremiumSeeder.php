<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoPremiumSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $user = User::query()->updateOrCreate(
                ['email' => 'admin@hitungcuan.test'],
                [
                    'username' => 'Admin HitungCuan',
                    'password' => 'Admin123!',
                ]
            );
            $user->forceFill([
                'account_tier' => 'premium',
                'premium_until' => now()->addYear(),
                'ai_usage_this_month' => 0,
                'last_ai_reset' => now(),
            ])->save();

            $business = $user->businesses()->updateOrCreate(
                ['name' => 'Dapur Cuan Nusantara']
            );

            $fixedCosts = [
                'Sewa tempat' => 1_500_000,
                'Listrik & gas' => 650_000,
                'Gaji pegawai' => 2_500_000,
                'Internet & operasional' => 350_000,
            ];

            foreach ($fixedCosts as $name => $amount) {
                $business->fixedCosts()->updateOrCreate(
                    ['name' => $name],
                    ['amount' => $amount]
                );
            }

            $ingredients = collect([
                ['name' => 'Kerupuk Mawar', 'purchase_qty' => 1000, 'unit' => 'gram', 'purchase_price' => 28_000],
                ['name' => 'Telur Ayam', 'purchase_qty' => 30, 'unit' => 'pcs', 'purchase_price' => 54_000],
                ['name' => 'Bumbu Seblak', 'purchase_qty' => 500, 'unit' => 'gram', 'purchase_price' => 45_000],
                ['name' => 'Tepung Terigu', 'purchase_qty' => 1000, 'unit' => 'gram', 'purchase_price' => 14_000],
                ['name' => 'Cokelat Bubuk', 'purchase_qty' => 500, 'unit' => 'gram', 'purchase_price' => 62_500],
                ['name' => 'Gula Pasir', 'purchase_qty' => 1000, 'unit' => 'gram', 'purchase_price' => 18_000],
                ['name' => 'Kopi Espresso', 'purchase_qty' => 1000, 'unit' => 'ml', 'purchase_price' => 120_000],
                ['name' => 'Susu Segar', 'purchase_qty' => 1000, 'unit' => 'ml', 'purchase_price' => 22_000],
                ['name' => 'Gelas Plastik', 'purchase_qty' => 50, 'unit' => 'pcs', 'purchase_price' => 40_000],
            ])->mapWithKeys(function (array $ingredient) use ($business) {
                $model = $business->ingredients()->updateOrCreate(
                    ['name' => $ingredient['name'], 'unit' => $ingredient['unit']],
                    [
                        ...$ingredient,
                        'unit_price' => round(
                            $ingredient['purchase_price'] / $ingredient['purchase_qty'],
                            4
                        ),
                    ]
                );

                return [$ingredient['name'] => $model];
            });

            $products = [
                [
                    'name' => 'Seblak Pedas',
                    'margin' => 40,
                    'selling_price' => 18_000,
                    'recipe' => [
                        'Kerupuk Mawar' => 120,
                        'Telur Ayam' => 1,
                        'Bumbu Seblak' => 25,
                    ],
                ],
                [
                    'name' => 'Brownies Cokelat',
                    'margin' => 45,
                    'selling_price' => 32_000,
                    'recipe' => [
                        'Tepung Terigu' => 180,
                        'Cokelat Bubuk' => 60,
                        'Gula Pasir' => 120,
                        'Telur Ayam' => 2,
                    ],
                ],
                [
                    'name' => 'Es Kopi Susu',
                    'margin' => 50,
                    'selling_price' => 22_000,
                    'recipe' => [
                        'Kopi Espresso' => 40,
                        'Susu Segar' => 160,
                        'Gula Pasir' => 20,
                        'Gelas Plastik' => 1,
                    ],
                ],
            ];

            $seededProducts = collect();

            foreach ($products as $productData) {
                $product = $business->products()->updateOrCreate(
                    ['name' => $productData['name']],
                    ['desired_margin' => $productData['margin']]
                );

                $product->recipeItems()->delete();

                foreach ($productData['recipe'] as $ingredientName => $quantity) {
                    $product->recipeItems()->create([
                        'ingredient_id' => $ingredients[$ingredientName]->id,
                        'quantity_needed' => $quantity,
                    ]);
                }

                $seededProducts->put($productData['name'], [
                    'model' => $product->load('recipeItems.ingredient'),
                    'selling_price' => $productData['selling_price'],
                ]);
            }

            $business->salesLogs()->delete();

            $salesPattern = [
                ['days_ago' => 13, 'product' => 'Seblak Pedas', 'quantity' => 18],
                ['days_ago' => 12, 'product' => 'Es Kopi Susu', 'quantity' => 24],
                ['days_ago' => 10, 'product' => 'Brownies Cokelat', 'quantity' => 9],
                ['days_ago' => 8, 'product' => 'Seblak Pedas', 'quantity' => 27],
                ['days_ago' => 7, 'product' => 'Es Kopi Susu', 'quantity' => 31],
                ['days_ago' => 5, 'product' => 'Brownies Cokelat', 'quantity' => 12],
                ['days_ago' => 3, 'product' => 'Seblak Pedas', 'quantity' => 34],
                ['days_ago' => 2, 'product' => 'Es Kopi Susu', 'quantity' => 28],
                ['days_ago' => 0, 'product' => 'Brownies Cokelat', 'quantity' => 14],
            ];

            foreach ($salesPattern as $sale) {
                $productData = $seededProducts[$sale['product']];
                $hpp = $productData['model']->recipeItems->sum(
                    fn ($item) => (float) $item->quantity_needed * (float) $item->ingredient->unit_price
                );

                $business->salesLogs()->create([
                    'product_id' => $productData['model']->id,
                    'quantity_sold' => $sale['quantity'],
                    'sold_at_price' => $productData['selling_price'],
                    'total_hpp' => round($hpp * $sale['quantity'], 2),
                    'sold_at' => Carbon::now()->subDays($sale['days_ago'])->setTime(12, 0),
                ]);
            }
        });
    }
}
