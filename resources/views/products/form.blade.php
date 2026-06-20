@extends('layouts.app', ['title' => ($product ? 'Edit' : 'Buat').' Produk - HitungCuan'])

@section('content')
@php
    $savedRecipe = old('recipe', $product?->recipeItems->map(fn ($item) => [
        'ingredient_id' => $item->ingredient_id,
        'quantity_needed' => (float) $item->quantity_needed,
    ])->all() ?? []);
@endphp
<div class="page-heading">
    <div><span class="page-kicker">{{ $product ? 'Edit produk' : 'Produk baru' }}</span><h1>{{ $product ? $product->name : 'Buat produk dan resep' }}</h1><p>Susun komposisi bahan untuk menghitung HPP dan rekomendasi harga.</p></div>
</div>

@if ($ingredients->isEmpty())
    <section class="empty-state">
        <div>
            <i data-lucide="package-open"></i>
            <h2>Bahan baku belum tersedia</h2>
            <p>Tambahkan minimal satu bahan sebelum menyusun resep produk.</p>
            <a class="button button-primary" href="{{ route('ingredients.index') }}">Tambah bahan</a>
        </div>
    </section>
@else
<form class="product-form" method="POST" action="{{ $product ? route('products.update', $product) : route('products.store') }}" data-recipe-builder data-ai-url="{{ route('ai.parse-recipe') }}">
    @csrf
    @if ($product) @method('PUT') @endif

    <section class="panel">
        <div class="panel-heading">
            <div><h2>Informasi produk</h2><p>Nama produk dan target margin keuntungan.</p></div>
        </div>
        <div class="form-grid">
            <label>Nama produk<input name="name" value="{{ old('name', $product?->name) }}" required placeholder="Contoh: Seblak Pedas"></label>
            <label>Target margin<div class="suffix-input"><input type="number" name="desired_margin" value="{{ old('desired_margin', $product?->desired_margin ?? 40) }}" min="0.01" max="95" step="0.01" required><span>%</span></div></label>
        </div>
    </section>

    <section class="panel ai-panel">
        <div class="panel-heading">
            <div>
                <div class="ai-header"><i data-lucide="sparkles"></i><h2>Generate resep dengan AI</h2><span class="optional-badge">Opsional</span></div>
                <p>AI akan mencocokkan detail resep dengan bahan baku yang sudah tersedia.</p>
            </div>
        </div>
        <textarea name="recipe_text" rows="6" placeholder="Ceritakan detail resep atau cara pembuatan produk Anda secara santai di sini..."></textarea>
        <div class="ai-footer">
            <div>
                <div class="ai-quota">
                    @if (auth()->user()->isPremium())
                        Kuota AI: Premium tanpa batas bulanan
                    @else
                        Kuota AI: {{ auth()->user()->ai_usage_this_month }}/5 gratis bulan ini
                    @endif
                </div>
                <div class="ai-status" data-ai-status>AI hanya dijalankan saat tombol ditekan.</div>
            </div>
            <button class="button button-primary" type="button" data-ai-parse>
                <i data-lucide="sparkles"></i>
                Generate dengan AI
            </button>
        </div>
    </section>

    <section class="panel">
        <div class="section-heading">
            <div><h2>Komposisi resep</h2><p>Jumlah bahan yang digunakan untuk satu unit produk.</p></div>
            <button class="button button-secondary" type="button" data-add-row><i data-lucide="plus"></i>Tambah bahan</button>
        </div>
        <div class="recipe-list" data-recipe-list>
            @foreach ($savedRecipe as $index => $item)
                <div class="recipe-row">
                    <label>Bahan
                        <select name="recipe[{{ $index }}][ingredient_id]" required>
                            <option value="">Pilih bahan</option>
                            @foreach ($ingredients as $ingredient)
                                <option value="{{ $ingredient->id }}" @selected(($item['ingredient_id'] ?? '') === $ingredient->id) data-name="{{ strtolower($ingredient->name) }}" data-unit="{{ $ingredient->unit }}">{{ $ingredient->name }} - Rp{{ number_format((float) $ingredient->unit_price, 2, ',', '.') }}/{{ $ingredient->unit }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Jumlah<input type="number" name="recipe[{{ $index }}][quantity_needed]" value="{{ $item['quantity_needed'] ?? '' }}" min="0.01" step="0.01" required></label>
                    <button class="icon-button danger" type="button" data-remove-row aria-label="Hapus bahan"><i data-lucide="trash-2"></i></button>
                </div>
            @endforeach
        </div>
    </section>

    <div class="form-actions">
        <a class="button button-secondary" href="{{ $product ? route('products.show', $product) : route('products.index') }}">Batal</a>
        <button class="button button-primary" type="submit"><i data-lucide="save"></i>{{ $product ? 'Simpan perubahan' : 'Simpan produk' }}</button>
    </div>

    <template data-recipe-template>
        <div class="recipe-row">
            <label>Bahan
                <select name="recipe[__INDEX__][ingredient_id]" required>
                    <option value="">Pilih bahan</option>
                    @foreach ($ingredients as $ingredient)
                        <option value="{{ $ingredient->id }}" data-name="{{ strtolower($ingredient->name) }}" data-unit="{{ $ingredient->unit }}">{{ $ingredient->name }} - Rp{{ number_format((float) $ingredient->unit_price, 2, ',', '.') }}/{{ $ingredient->unit }}</option>
                    @endforeach
                </select>
            </label>
            <label>Jumlah<input type="number" name="recipe[__INDEX__][quantity_needed]" min="0.01" step="0.01" required></label>
            <button class="icon-button danger" type="button" data-remove-row aria-label="Hapus bahan"><i data-lucide="trash-2"></i></button>
        </div>
    </template>
</form>
@endif
@endsection
