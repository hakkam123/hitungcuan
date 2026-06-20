<?php

namespace App\Http\Controllers;

use App\Models\SaleLog;
use App\Services\FinancialCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleLogController extends Controller
{
    public function index(Request $request): View
    {
        $business = $this->currentBusiness($request);

        return view('sales.index', [
            'products' => $business->products()->orderBy('name')->get(),
            'sales' => $business->salesLogs()
                ->with('product')
                ->latest('sold_at')
                ->paginate(20),
        ]);
    }

    public function store(
        Request $request,
        FinancialCalculator $calculator
    ): RedirectResponse {
        $validated = $request->validate([
            'product_id' => ['required', 'uuid'],
            'quantity_sold' => ['required', 'integer', 'min:1', 'max:1000000'],
            'sold_at_price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'sold_at' => ['required', 'date', 'before_or_equal:now'],
        ]);

        $business = $this->currentBusiness($request);
        $product = $business->products()
            ->with('recipeItems.ingredient')
            ->findOrFail($validated['product_id']);
        $analysis = $calculator->analyze($product, 0);

        $business->salesLogs()->create([
            ...$validated,
            'total_hpp' => $analysis['hpp'] * $validated['quantity_sold'],
        ]);

        return back()->with('success', 'Penjualan berhasil dicatat.');
    }

    public function destroy(Request $request, SaleLog $sale): RedirectResponse
    {
        abort_unless($sale->business_id === $this->currentBusiness($request)->id, 404);
        $sale->delete();

        return back()->with('success', 'Catatan penjualan berhasil dihapus.');
    }
}
