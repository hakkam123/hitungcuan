<?php

namespace App\Http\Controllers;

use App\Services\FinancialCalculator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, FinancialCalculator $calculator): View
    {
        $user = $request->user();
        $business = $this->currentBusiness($request);
        $totalFixedCosts = (float) $business->fixedCosts()->sum('amount');
        $products = $business->products()
            ->with('recipeItems.ingredient')
            ->latest()
            ->get();

        $analyses = $products->mapWithKeys(
            fn ($product) => [$product->id => $calculator->analyze($product, $totalFixedCosts)]
        );

        $monthlySales = $business->salesLogs()
            ->whereBetween('sold_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->get();
        $monthlyRevenue = $monthlySales->sum(
            fn ($sale) => (float) $sale->sold_at_price * $sale->quantity_sold
        );
        $monthlyGrossProfit = $monthlyRevenue - $monthlySales->sum('total_hpp');
        $monthlyUnits = $monthlySales->sum('quantity_sold');
        $averageProfitPerUnit = $monthlyUnits > 0 ? $monthlyGrossProfit / $monthlyUnits : 0;
        $remainingFixedCost = max(0, $totalFixedCosts - $monthlyGrossProfit);
        $dailyRevenue = $monthlySales
            ->groupBy(fn ($sale) => $sale->sold_at->format('Y-m-d'))
            ->map(fn ($sales) => $sales->sum(
                fn ($sale) => (float) $sale->sold_at_price * $sale->quantity_sold
            ));
        $averageMargin = $products->avg(fn ($product) => (float) $product->desired_margin) ?? 0;
        $averageProductBep = $analyses
            ->pluck('bep_units')
            ->filter()
            ->average();
        $targetBep = auth()->user()->isPremium() && $monthlySales->isNotEmpty()
            ? $remainingFixedCost > 0 && $averageProfitPerUnit > 0
                ? (int) ceil($remainingFixedCost / $averageProfitPerUnit)
                : 0
            : ($averageProductBep ? (int) ceil($averageProductBep) : null);
        $cumulativeProfit = 0;
        $chartData = $monthlySales
            ->sortBy('sold_at')
            ->groupBy(fn ($sale) => $sale->sold_at->format('Y-m-d'))
            ->map(function ($sales, $date) use (&$cumulativeProfit) {
                $dailyProfit = $sales->sum(
                    fn ($sale) => ((float) $sale->sold_at_price * $sale->quantity_sold)
                        - (float) $sale->total_hpp
                );
                $cumulativeProfit += $dailyProfit;

                return [
                    'date' => $date,
                    'label' => $sales->first()->sold_at->format('d M'),
                    'profit' => round($cumulativeProfit, 2),
                ];
            })
            ->values();

        return view('dashboard', [
            'business' => $business,
            'totalFixedCosts' => $totalFixedCosts,
            'ingredientCount' => $business->ingredients()->count(),
            'products' => $products,
            'analyses' => $analyses,
            'monthlySales' => $monthlySales,
            'monthlyNetProfit' => $monthlyGrossProfit - $totalFixedCosts,
            'remainingBepUnits' => $remainingFixedCost > 0 && $averageProfitPerUnit > 0
                ? (int) ceil($remainingFixedCost / $averageProfitPerUnit)
                : 0,
            'dailyRevenue' => $dailyRevenue,
            'averageMargin' => $averageMargin,
            'targetBep' => $targetBep,
            'chartData' => $chartData,
        ]);
    }
}
