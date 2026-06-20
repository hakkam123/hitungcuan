@extends('layouts.app', ['title' => 'Biaya Tetap - HitungCuan'])

@section('content')
<div class="page-heading">
    <div><span class="page-kicker">Komponen BEP</span><h1>Biaya Tetap</h1><p>Pengeluaran rutin bulanan yang tidak berubah mengikuti volume produksi.</p></div>
</div>

<div class="content-grid">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div class="panel-heading-main"><span class="panel-icon"><i data-lucide="plus"></i></span><div><h2>Tambah biaya</h2><p>Masukkan satu pos pengeluaran bulanan.</p></div></div>
        </div>
        <form class="stack-form" method="POST" action="{{ route('fixed-costs.store') }}">
            @csrf
            <label>Nama pengeluaran<input name="name" value="{{ old('name') }}" required placeholder="Contoh: Sewa tempat"></label>
            <label>Nominal per bulan<div class="money-input"><span>Rp</span><input type="number" name="amount" value="{{ old('amount') }}" min="0" step="100" required placeholder="1500000"></div></label>
            <button class="button button-primary" type="submit"><i data-lucide="save"></i>Simpan biaya</button>
        </form>
    </section>

    <section class="panel">
        <div class="section-heading"><div><h2>Daftar biaya</h2><p>{{ $fixedCosts->count() }} pos pengeluaran bulanan</p></div><strong>Rp{{ number_format($fixedCosts->sum('amount'), 0, ',', '.') }}</strong></div>
        @if ($fixedCosts->isEmpty())
            <div class="empty-table">Belum ada biaya tetap.</div>
        @else
            <div class="data-table-wrap">
                <table class="data-table">
                    <thead><tr><th>Nama pengeluaran</th><th class="numeric">Nominal bulanan</th><th class="actions">Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($fixedCosts as $cost)
                        <tr>
                            <td colspan="3">
                                <form class="table-form" method="POST" action="{{ route('fixed-costs.update', $cost) }}">
                                    @csrf @method('PUT')
                                    <div class="table-form-grid cost-table-grid">
                                        <input name="name" value="{{ $cost->name }}" aria-label="Nama biaya">
                                        <div class="money-input"><span>Rp</span><input type="number" name="amount" value="{{ (float) $cost->amount }}" min="0" step="100" aria-label="Nominal biaya"></div>
                                        <div class="table-actions">
                                            <button class="icon-button" type="submit" title="Simpan"><i data-lucide="save"></i></button>
                                            <button class="icon-button danger" type="submit" form="delete-cost-{{ $cost->id }}" title="Hapus"><i data-lucide="trash-2"></i></button>
                                        </div>
                                    </div>
                                </form>
                                <form id="delete-cost-{{ $cost->id }}" method="POST" action="{{ route('fixed-costs.destroy', $cost) }}" data-confirm="Hapus biaya ini?">@csrf @method('DELETE')</form>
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
