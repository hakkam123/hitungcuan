@extends('layouts.app', ['title' => 'Bahan Baku - HitungCuan'])

@section('content')
<div class="page-heading">
    <div><span class="page-kicker">Master data</span><h1>Bahan Baku</h1><p>Harga per satuan terkecil dihitung otomatis dari data pembelian.</p></div>
</div>

<div class="content-grid">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div class="panel-heading-main"><span class="panel-icon"><i data-lucide="plus"></i></span><div><h2>Tambah bahan</h2><p>Gunakan gram, ml, atau pcs sebagai satuan dasar.</p></div></div>
        </div>
        <form class="stack-form" method="POST" action="{{ route('ingredients.store') }}">
            @csrf
            <label>Nama bahan<input name="name" value="{{ old('name') }}" required placeholder="Contoh: Tepung terigu"></label>
            <div class="form-grid">
                <label>Jumlah beli<input type="number" name="purchase_qty" value="{{ old('purchase_qty') }}" min="0.01" step="0.01" required placeholder="1000"></label>
                <label>Satuan<select name="unit" required><option value="gram">gram</option><option value="ml">ml</option><option value="pcs">pcs</option></select></label>
            </div>
            <label>Total harga beli<div class="money-input"><span>Rp</span><input type="number" name="purchase_price" value="{{ old('purchase_price') }}" min="0" step="100" required placeholder="12000"></div></label>
            <button class="button button-primary" type="submit"><i data-lucide="save"></i>Simpan bahan</button>
        </form>
    </section>

    <section class="panel">
        <div class="section-heading"><div><h2>Daftar bahan</h2><p>{{ $ingredients->count() }} bahan tersimpan</p></div></div>
        @if ($ingredients->isEmpty())
            <div class="empty-table">Belum ada bahan baku.</div>
        @else
            <div class="data-table-wrap">
                <table class="data-table">
                    <thead><tr><th>Bahan</th><th class="numeric">Jumlah beli</th><th>Satuan</th><th class="numeric">Harga beli</th><th class="numeric">Harga/unit</th><th class="actions">Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($ingredients as $ingredient)
                        <tr>
                            <td colspan="6">
                                <form method="POST" action="{{ route('ingredients.update', $ingredient) }}">
                                    @csrf @method('PUT')
                                    <div class="table-form-grid ingredient-table-grid">
                                        <input name="name" value="{{ $ingredient->name }}" aria-label="Nama bahan">
                                        <input class="numeric-input" type="number" name="purchase_qty" value="{{ (float) $ingredient->purchase_qty }}" min="0.01" step="0.01" aria-label="Jumlah beli">
                                        <select name="unit" aria-label="Satuan">@foreach (['gram', 'ml', 'pcs'] as $unit)<option value="{{ $unit }}" @selected($ingredient->unit === $unit)>{{ $unit }}</option>@endforeach</select>
                                        <div class="money-input"><span>Rp</span><input type="number" name="purchase_price" value="{{ (float) $ingredient->purchase_price }}" min="0" step="100" aria-label="Harga beli"></div>
                                        <span class="numeric-cell">Rp{{ number_format((float) $ingredient->unit_price, 2, ',', '.') }}</span>
                                        <div class="table-actions">
                                            <button class="icon-button" type="submit" title="Simpan"><i data-lucide="save"></i></button>
                                            <button class="icon-button danger" type="submit" form="delete-ingredient-{{ $ingredient->id }}" title="Hapus"><i data-lucide="trash-2"></i></button>
                                        </div>
                                    </div>
                                </form>
                                <form id="delete-ingredient-{{ $ingredient->id }}" method="POST" action="{{ route('ingredients.destroy', $ingredient) }}" data-confirm="Hapus bahan ini?">@csrf @method('DELETE')</form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
