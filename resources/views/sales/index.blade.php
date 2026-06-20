@extends('layouts.app', ['title' => 'Analisis Premium - HitungCuan'])

@section('content')
<div class="page-heading">
    <div><span class="page-kicker">Premium analytics</span><h1>Analisis Penjualan</h1><p>Catat realisasi penjualan untuk memantau omzet dan laba aktual.</p></div>
    <span class="tier-badge">Premium</span>
</div>

<div class="content-grid">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div class="panel-heading-main"><span class="panel-icon"><i data-lucide="plus"></i></span><div><h2>Catat penjualan</h2><p>Harga jual dicatat per unit.</p></div></div>
        </div>
        @if ($products->isEmpty())
            <div class="empty-inline">Buat produk terlebih dahulu.</div>
        @else
            <form class="stack-form" method="POST" action="{{ route('sales.store') }}">
                @csrf
                <label>Produk<select name="product_id" required><option value="">Pilih produk</option>@foreach ($products as $product)<option value="{{ $product->id }}" @selected(old('product_id') === $product->id)>{{ $product->name }}</option>@endforeach</select></label>
                <div class="form-grid">
                    <label>Jumlah terjual<input type="number" name="quantity_sold" value="{{ old('quantity_sold', 1) }}" min="1" required></label>
                    <label>Tanggal dan waktu<input type="datetime-local" name="sold_at" value="{{ old('sold_at', now()->format('Y-m-d\TH:i')) }}" max="{{ now()->format('Y-m-d\TH:i') }}" required></label>
                </div>
                <label>Harga jual per unit<div class="money-input"><span>Rp</span><input type="number" name="sold_at_price" value="{{ old('sold_at_price') }}" min="0" step="100" required placeholder="18500"></div></label>
                <button class="button button-primary" type="submit"><i data-lucide="save"></i>Simpan penjualan</button>
            </form>
        @endif
    </section>

    <section class="panel">
        <div class="section-heading"><div><h2>Riwayat penjualan</h2><p>HPP disimpan sebagai snapshot saat transaksi dibuat.</p></div></div>
        @if ($sales->isEmpty())
            <div class="empty-table">Belum ada penjualan yang dicatat.</div>
        @else
            <div class="data-table-wrap">
                <table class="data-table">
                    <thead><tr><th>Produk</th><th>Tanggal</th><th class="numeric">Qty</th><th class="numeric">Omzet</th><th class="numeric">Laba kotor</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($sales as $sale)
                        @php($revenue = (float) $sale->sold_at_price * $sale->quantity_sold)
                        <tr>
                            <td class="table-primary">{{ $sale->product->name }}</td>
                            <td class="table-secondary">{{ $sale->sold_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="numeric">{{ $sale->quantity_sold }}</td>
                            <td class="numeric">Rp{{ number_format($revenue, 0, ',', '.') }}</td>
                            <td class="numeric positive">Rp{{ number_format($revenue - (float) $sale->total_hpp, 0, ',', '.') }}</td>
                            <td class="actions"><form method="POST" action="{{ route('sales.destroy', $sale) }}" data-confirm="Hapus catatan penjualan ini?">@csrf @method('DELETE')<button class="icon-button danger" type="submit" title="Hapus"><i data-lucide="trash-2"></i></button></form></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            {{ $sales->links() }}
        @endif
    </section>
</div>
@endsection
