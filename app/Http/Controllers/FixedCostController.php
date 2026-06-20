<?php

namespace App\Http\Controllers;

use App\Models\FixedCost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FixedCostController extends Controller
{
    public function index(Request $request): View
    {
        return view('fixed-costs.index', [
            'fixedCosts' => $this->currentBusiness($request)->fixedCosts()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $this->currentBusiness($request)->fixedCosts()->create($validated);

        return back()->with('success', 'Biaya tetap berhasil ditambahkan.');
    }

    public function update(Request $request, FixedCost $fixedCost): RedirectResponse
    {
        $this->authorizeOwner($request, $fixedCost->business_id);
        $fixedCost->update($request->validate($this->rules()));

        return back()->with('success', 'Biaya tetap berhasil diperbarui.');
    }

    public function destroy(Request $request, FixedCost $fixedCost): RedirectResponse
    {
        $this->authorizeOwner($request, $fixedCost->business_id);
        $fixedCost->delete();

        return back()->with('success', 'Biaya tetap berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ];
    }

    private function authorizeOwner(Request $request, string $businessId): void
    {
        abort_unless($this->currentBusiness($request)->id === $businessId, 404);
    }
}
