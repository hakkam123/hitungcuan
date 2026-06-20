<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\FinancialCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request, FinancialCalculator $calculator): View
    {
        $business = $this->currentBusiness($request);
        $products = $business->products()
            ->with('recipeItems.ingredient')
            ->latest()
            ->get();
        $totalFixedCosts = (float) $business->fixedCosts()->sum('amount');

        return view('products.index', [
            'products' => $products,
            'analyses' => $products->mapWithKeys(
                fn ($product) => [$product->id => $calculator->analyze($product, $totalFixedCosts)]
            ),
        ]);
    }

    public function create(Request $request): View
    {
        return view('products.form', [
            'product' => null,
            'ingredients' => $this->currentBusiness($request)->ingredients()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules($request));
        $this->assertIngredientOwnership($request, $validated['recipe']);

        $product = DB::transaction(function () use ($request, $validated) {
            $product = $this->currentBusiness($request)->products()->create([
                'name' => $validated['name'],
                'desired_margin' => $validated['desired_margin'],
            ]);
            $this->replaceRecipe($product, $validated['recipe']);

            return $product;
        });

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Produk dan resep berhasil dibuat.');
    }

    public function show(
        Request $request,
        Product $product,
        FinancialCalculator $calculator
    ): View {
        $this->authorizeOwner($request, $product);
        $product->load('recipeItems.ingredient');

        return view('products.show', [
            'product' => $product,
            'analysis' => $calculator->analyze(
                $product,
                (float) $this->currentBusiness($request)->fixedCosts()->sum('amount')
            ),
        ]);
    }

    public function edit(Request $request, Product $product): View
    {
        $this->authorizeOwner($request, $product);

        return view('products.form', [
            'product' => $product->load('recipeItems'),
            'ingredients' => $this->currentBusiness($request)->ingredients()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);
        $validated = $request->validate($this->rules($request, $product));
        $this->assertIngredientOwnership($request, $validated['recipe']);

        DB::transaction(function () use ($product, $validated) {
            $product->update([
                'name' => $validated['name'],
                'desired_margin' => $validated['desired_margin'],
            ]);
            $this->replaceRecipe($product, $validated['recipe']);
        });

        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function rules(Request $request, ?Product $product = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products')
                    ->where('business_id', $this->currentBusiness($request)->id)
                    ->ignore($product),
            ],
            'desired_margin' => ['required', 'numeric', 'gt:0', 'max:95'],
            'recipe' => ['required', 'array', 'min:1'],
            'recipe.*.ingredient_id' => ['required', 'uuid', 'distinct'],
            'recipe.*.quantity_needed' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
        ];
    }

    private function assertIngredientOwnership(Request $request, array $recipe): void
    {
        $ingredientIds = collect($recipe)->pluck('ingredient_id');
        $ownedCount = $this->currentBusiness($request)->ingredients()
            ->whereIn('id', $ingredientIds)
            ->count();

        abort_unless($ownedCount === $ingredientIds->count(), 422);
    }

    private function replaceRecipe(Product $product, array $recipe): void
    {
        $product->recipeItems()->delete();

        foreach ($recipe as $item) {
            $product->recipeItems()->create($item);
        }
    }

    private function authorizeOwner(Request $request, Product $product): void
    {
        abort_unless(
            $this->currentBusiness($request)->id === $product->business_id,
            404
        );
    }
}
