@extends('layouts.app', ['title' => $product->name.' - HitungCuan'])

@section('content')
<div class="page-heading">
    <div><span class="page-kicker">Analisis produk</span><h1>{{ $product->name }}</h1><p>{{ $product->recipeItems->count() }} bahan dalam resep dengan target margin {{ number_format((float) $product->desired_margin, 1, ',', '.') }}%.</p></div>
    <div class="heading-actions">
        <a class="button button-secondary" href="{{ route('products.edit', $product) }}"><i data-lucide="pencil"></i>Edit resep</a>
        <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="Hapus produk beserta resepnya?">@csrf @method('DELETE')<button class="button button-danger" type="submit"><i data-lucide="trash-2"></i>Hapus</button></form>
    </div>
</div>

<section class="analysis-summary">
    <article class="primary-metric"><small>Rekomendasi harga jual</small><strong>Rp{{ number_format($analysis['selling_price'], 0, ',', '.') }}</strong></article>
    <article><small>HPP per unit</small><strong>Rp{{ number_format($analysis['hpp'], 0, ',', '.') }}</strong></article>
    <article><small>Profit per unit</small><strong class="positive">Rp{{ number_format($analysis['profit'], 0, ',', '.') }}</strong></article>
    <article><small>BEP bulanan</small><strong>{{ $analysis['bep_units'] ?? '—' }} unit</strong></article>
</section>

<section class="panel">
    <div class="section-heading"><div><h2>Rincian biaya resep</h2><p>Kontribusi setiap bahan terhadap total HPP.</p></div></div>
    <div class="cost-breakdown">
        @foreach ($product->recipeItems as $item)
            <div>
                <span><b>{{ $item->ingredient->name }}</b><small>{{ number_format((float) $item->quantity_needed, 2, ',', '.') }} {{ $item->ingredient->unit }} x Rp{{ number_format((float) $item->ingredient->unit_price, 2, ',', '.') }}</small></span>
                <strong>Rp{{ number_format((float) $item->quantity_needed * (float) $item->ingredient->unit_price, 0, ',', '.') }}</strong>
            </div>
        @endforeach
        <div class="breakdown-total"><span>Total HPP</span><strong>Rp{{ number_format($analysis['hpp'], 0, ',', '.') }}</strong></div>
    </div>
</section>
@endsection
