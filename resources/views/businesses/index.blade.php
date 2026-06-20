@extends('layouts.app', ['title' => 'Kelola Usaha - HitungCuan'])

@section('content')
<div class="page-heading">
    <div><span class="page-kicker">Workspace</span><h1>Kelola Usaha</h1><p>Setiap usaha memiliki data biaya, bahan, produk, dan penjualan yang terpisah.</p></div>
    @if (! auth()->user()->isPremium()) <a class="button button-premium" href="{{ route('pricing') }}"><i data-lucide="crown"></i>Upgrade Premium</a> @endif
</div>

<div class="content-grid">
    <section class="panel">
        <div class="panel-heading"><div><h2>Tambah usaha</h2><p>{{ auth()->user()->isPremium() ? 'Buat workspace baru untuk usaha atau cabang lain.' : 'Multi-usaha tersedia pada paket Premium.' }}</p></div></div>
        <form class="stack-form" method="POST" action="{{ route('businesses.store') }}">
            @csrf
            <label>Nama usaha<input name="name" required placeholder="Nama usaha atau cabang" @disabled(! auth()->user()->isPremium())></label>
            <button class="button {{ auth()->user()->isPremium() ? 'button-primary' : 'button-disabled' }}" type="submit" @disabled(! auth()->user()->isPremium())><i data-lucide="plus"></i>Tambah usaha</button>
        </form>
    </section>

    <section class="panel">
        <div class="section-heading"><div><h2>Daftar usaha</h2><p>{{ $businesses->count() }} workspace terdaftar</p></div></div>
        <div class="business-list">
            @foreach ($businesses as $business)
                <div class="business-row">
                    <span class="business-icon"><i data-lucide="building-2"></i></span>
                    <div><strong>{{ $business->name }}</strong><small>{{ $business->id === $currentBusiness->id ? 'Workspace aktif' : 'Workspace terpisah' }}</small></div>
                    @if ($business->id !== $currentBusiness->id)
                        <form method="POST" action="{{ route('businesses.switch', $business) }}">@csrf<button class="button button-secondary" type="submit">Pilih</button></form>
                    @else
                        <span class="status-badge">Aktif</span>
                    @endif
                    @if ($businesses->count() > 1)
                        <form method="POST" action="{{ route('businesses.destroy', $business) }}" data-confirm="Semua data usaha ini akan dihapus permanen. Lanjutkan?">@csrf @method('DELETE')<button class="icon-button danger" type="submit" title="Hapus"><i data-lucide="trash-2"></i></button></form>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
