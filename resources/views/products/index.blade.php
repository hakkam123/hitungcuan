@extends('layouts.app', ['title' => 'Produk & Resep - HitungCuan'])

@section('content')
<div class="page-heading">
    <div><span class="page-kicker">Katalog produk</span><h1>Produk & Resep</h1><p>Analisis HPP dan harga jual berdasarkan komposisi bahan.</p></div>
    <a class="button button-primary" href="{{ route('products.create') }}"><i data-lucide="plus"></i>Produk baru</a>
</div>

@if ($products->isEmpty())
    <section class="empty-state">
        <div><i data-lucide="notebook-tabs"></i><h2>Belum ada produk</h2><p>Tambahkan bahan baku, lalu susun resep produk pertama.</p><a class="button button-primary" href="{{ route('products.create') }}">Buat produk</a></div>
    </section>
@else
    <div class="product-grid">
    @foreach ($products as $product)
        @php($analysis = $analyses[$product->id])
        <a class="product-card" href="{{ route('products.show', $product) }}">
            <div class="product-card-head"><i data-lucide="notebook-text"></i><span class="margin-badge">{{ number_format((float) $product->desired_margin, 0) }}% margin</span></div>
            <h3>{{ $product->name }}</h3>
            <small>Rekomendasi harga jual</small>
            <strong class="selling-price">Rp{{ number_format($analysis['selling_price'], 0, ',', '.') }}</strong>
            <div class="product-meta">
                <span>HPP<b>Rp{{ number_format($analysis['hpp'], 0, ',', '.') }}</b></span>
                <span>Target BEP<b>{{ $analysis['bep_units'] ?? '—' }} unit</b></span>
            </div>
        </a>
    @endforeach
    </div>
@endif
@endsection
