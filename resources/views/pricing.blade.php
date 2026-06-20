@extends('layouts.app', ['title' => 'HitungCuan Premium'])

@section('content')
<div class="pricing-heading">
    <span class="page-kicker">Paket akun</span>
    <h1>Fitur yang bertumbuh bersama usaha Anda</h1>
    <p>Kalkulasi inti tersedia untuk semua akun. Premium menambahkan pencatatan realisasi dan multi-usaha.</p>
</div>

<div class="pricing-grid">
    <article class="pricing-card">
        <span class="page-kicker">Free</span>
        <h2>Rp0 <small>/ selamanya</small></h2>
        <p>Untuk satu usaha yang sedang menata struktur biaya.</p>
        <ul>
            <li><i data-lucide="check"></i>1 workspace usaha</li>
            <li><i data-lucide="check"></i>Produk dan bahan tanpa batas</li>
            <li><i data-lucide="check"></i>Kalkulasi HPP, margin, dan BEP</li>
            <li><i data-lucide="check"></i>5 kali penggunaan AI per bulan</li>
        </ul>
        <span class="button button-disabled">{{ auth()->user()->isPremium() ? 'Paket dasar' : 'Paket aktif' }}</span>
    </article>
    <article class="pricing-card featured">
        <span class="popular-badge">Direkomendasikan</span>
        <span class="page-kicker">Premium</span>
        <h2>Rp49.000 <small>/ bulan</small></h2>
        <p>Untuk bisnis yang ingin mengukur performa aktual dan mengelola banyak usaha.</p>
        <ul>
            <li><i data-lucide="check"></i>Multi-usaha dan cabang</li>
            <li><i data-lucide="check"></i>Penggunaan AI tanpa kuota bulanan</li>
            <li><i data-lucide="check"></i>Catatan penjualan harian</li>
            <li><i data-lucide="check"></i>Analisis laba aktual dan progres BEP</li>
            <li><i data-lucide="check"></i>Snapshot HPP setiap transaksi</li>
        </ul>
        @if (auth()->user()->isPremium())
            <span class="button button-premium">Premium aktif{{ auth()->user()->premium_until ? ' sampai '.auth()->user()->premium_until->translatedFormat('d M Y') : '' }}</span>
        @else
            <a class="button button-premium" href="mailto:billing@hitungcuan.test?subject=Upgrade HitungCuan Premium">Hubungi untuk upgrade</a>
        @endif
    </article>
</div>
<p class="pricing-note">Checkout otomatis belum diaktifkan. Status langganan siap dihubungkan ke webhook penyedia pembayaran.</p>
@endsection
