<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function index(Request $request): View
    {
        return view('ingredients.index', [
            'ingredients' => $this->currentBusiness($request)->ingredients()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules($request));
        $this->currentBusiness($request)->ingredients()->create($this->withUnitPrice($validated));

        return back()->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $this->authorizeOwner($request, $ingredient);
        $validated = $request->validate($this->rules($request, $ingredient));
        $ingredient->update($this->withUnitPrice($validated));

        return back()->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $this->authorizeOwner($request, $ingredient);

        if ($ingredient->recipeItems()->exists()) {
            return back()->withErrors([
                'ingredient' => 'Bahan masih dipakai dalam resep. Hapus dari resep terlebih dahulu.',
            ]);
        }

        $ingredient->delete();

        return back()->with('success', 'Bahan baku berhasil dihapus.');
    }

    private function rules(Request $request, ?Ingredient $ingredient = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('ingredients')
                    ->where('business_id', $this->currentBusiness($request)->id)
                    ->where('unit', $request->input('unit'))
                    ->ignore($ingredient),
            ],
            'purchase_qty' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'unit' => ['required', Rule::in(['gram', 'ml', 'pcs'])],
            'purchase_price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ];
    }

    private function withUnitPrice(array $validated): array
    {
        $validated['unit_price'] = round(
            (float) $validated['purchase_price'] / (float) $validated['purchase_qty'],
            4
        );

        return $validated;
    }

    private function authorizeOwner(Request $request, Ingredient $ingredient): void
    {
        abort_unless(
            $this->currentBusiness($request)->id === $ingredient->business_id,
            404
        );
    }
}
