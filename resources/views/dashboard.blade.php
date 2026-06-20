@extends('layouts.app', ['title' => 'Dashboard - HitungCuan'])

@section('content')
<div class="page-heading">
    <div>
        <span class="page-kicker">{{ $business->name }}</span>
        <h1>Dashboard</h1>
        <p>Ringkasan biaya, margin, dan progres break-even bulan berjalan.</p>
    </div>
    <a class="button button-primary" href="{{ route('products.create') }}">
        <i data-lucide="plus"></i>
        Produk baru
    </a>
</div>

<section class="metric-grid">
    <article class="metric-card">
        <div class="metric-label">
            <span>Total Biaya Tetap</span>
            <i data-lucide="receipt-text"></i>
        </div>
        <strong class="metric-value">Rp{{ number_format($totalFixedCosts, 0, ',', '.') }}</strong>
        <p>Akumulasi biaya operasional per bulan</p>
    </article>
    <article class="metric-card">
        <div class="metric-label">
            <span>Rata-rata Margin</span>
            <i data-lucide="percent"></i>
        </div>
        <strong class="metric-value">{{ number_format($averageMargin, 1, ',', '.') }}%</strong>
        <p>Dari {{ $products->count() }} produk aktif</p>
    </article>
    <article class="metric-card">
        <div class="metric-label">
            <span>Target BEP Bulan Ini</span>
            <i data-lucide="target"></i>
        </div>
        <strong class="metric-value">{{ $targetBep !== null ? number_format($targetBep, 0, ',', '.') : '—' }}</strong>
        <p>{{ auth()->user()->isPremium() && $monthlySales->isNotEmpty() ? 'Estimasi unit tersisa' : 'Estimasi unit penjualan' }}</p>
    </article>
</section>

<section class="dashboard-grid">
    <article class="panel chart-panel">
        <div class="section-heading">
            <div>
                <h2>Progres menuju break-even</h2>
                <p>Akumulasi laba kotor dibandingkan total biaya tetap.</p>
            </div>
            <div class="chart-legend">
                <span class="legend-item"><i class="legend-dot"></i>Laba kumulatif</span>
                <span class="legend-item"><i class="legend-line"></i>Break-even</span>
            </div>
        </div>

        @if ($chartData->isNotEmpty())
            @php
                $chartMax = max(1, $totalFixedCosts, (float) $chartData->max('profit'));
                $chartCount = $chartData->count();
                $chartPoints = $chartData->map(function ($point, $index) use ($chartMax, $chartCount) {
                    $x = $chartCount === 1 ? 50 : ($index / ($chartCount - 1)) * 100;
                    $y = 100 - min(100, ((float) $point['profit'] / $chartMax) * 100);
                    return round($x, 2).','.round($y, 2);
                })->implode(' ');
                $areaPoints = '0,100 '.$chartPoints.' 100,100';
                $bepTop = 100 - min(100, ($totalFixedCosts / $chartMax) * 100);
            @endphp
            <div class="chart-wrap">
                <i class="chart-grid-line"></i><i class="chart-grid-line"></i><i class="chart-grid-line"></i>
                <div class="chart-bep-line" style="top: {{ $bepTop }}%">
                    <span>BEP Rp{{ number_format($totalFixedCosts, 0, ',', '.') }}</span>
                </div>
                <svg class="chart-area" viewBox="0 0 100 100" preserveAspectRatio="none" aria-label="Grafik laba kumulatif">
                    <polygon points="{{ $areaPoints }}"></polygon>
                    <polyline points="{{ $chartPoints }}"></polyline>
                </svg>
            </div>
            <div class="chart-axis">
                @foreach ($chartData as $point)
                    <span>{{ $point['label'] }}</span>
                @endforeach
            </div>
        @else
            <div class="chart-empty">
                {{ auth()->user()->isPremium() ? 'Belum ada data penjualan bulan ini.' : 'Grafik realisasi tersedia pada paket Premium.' }}
            </div>
        @endif
    </article>

    <aside class="panel insight-panel">
        <div class="section-heading">
            <div><h2>Realisasi bulan ini</h2><p>Ringkasan penjualan aktual.</p></div>
        </div>
        <div class="insight-row">
            <span>Unit terjual</span>
            <strong>{{ number_format($monthlySales->sum('quantity_sold'), 0, ',', '.') }}</strong>
        </div>
        <div class="insight-row">
            <span>Laba bersih setelah biaya tetap</span>
            <strong class="{{ $monthlyNetProfit >= 0 ? 'positive' : 'negative' }}">
                {{ $monthlyNetProfit < 0 ? '-' : '' }}Rp{{ number_format(abs($monthlyNetProfit), 0, ',', '.') }}
            </strong>
        </div>
        <div class="insight-row">
            <span>Bahan baku terdaftar</span>
            <strong>{{ $ingredientCount }}</strong>
        </div>
        @if (auth()->user()->isPremium())
            <a class="button button-secondary" href="{{ route('sales.index') }}">
                <i data-lucide="arrow-up-right"></i>
                Kelola penjualan
            </a>
        @else
            <div class="premium-note">
                Catat penjualan aktual dan lihat laba riil dengan Premium.
                <a href="{{ route('pricing') }}">Lihat paket <i data-lucide="arrow-right"></i></a>
            </div>
        @endif
    </aside>
</section>

<section class="panel">
    <div class="section-heading">
        <div><h2>Ringkasan produk</h2><p>HPP dan rekomendasi harga berdasarkan resep terbaru.</p></div>
        <a class="button button-secondary" href="{{ route('products.index') }}">Lihat semua</a>
    </div>
    @if ($products->isEmpty())
        <div class="empty-table">Belum ada produk yang dapat dianalisis.</div>
    @else
        <div class="data-table-wrap">
            <table class="data-table">
                <thead><tr><th>Produk</th><th class="numeric">Margin</th><th class="numeric">HPP</th><th class="numeric">Harga jual</th><th class="numeric">Profit/unit</th><th></th></tr></thead>
                <tbody>
                @foreach ($products->take(6) as $product)
                    @php($analysis = $analyses[$product->id])
                    <tr>
                        <td class="table-primary">{{ $product->name }}</td>
                        <td class="numeric">{{ number_format((float) $product->desired_margin, 1, ',', '.') }}%</td>
                        <td class="numeric">Rp{{ number_format($analysis['hpp'], 0, ',', '.') }}</td>
                        <td class="numeric table-primary">Rp{{ number_format($analysis['selling_price'], 0, ',', '.') }}</td>
                        <td class="numeric positive">Rp{{ number_format($analysis['profit'], 0, ',', '.') }}</td>
                        <td class="actions"><a class="icon-button" href="{{ route('products.show', $product) }}" aria-label="Lihat {{ $product->name }}"><i data-lucide="arrow-up-right"></i></a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
