@extends('layouts.app', ['title' => 'Masuk - HitungCuan'])

@section('content')
<main class="auth-page">
    <section class="auth-panel">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark"><i data-lucide="chart-no-axes-combined"></i></span><span>HitungCuan</span></a>
        <div class="auth-copy"><span class="page-kicker">Financial clarity for SMBs</span><h1>Kelola harga dan profit dengan lebih terukur.</h1><p>Semua komponen biaya dan kalkulasi usaha dalam satu workspace.</p></div>
    </section>
    <section class="auth-form-wrap">
        <form class="auth-form" method="POST" action="{{ route('login.store') }}">
            @csrf
            <div><span class="page-kicker">Akses akun</span><h2>Masuk ke HitungCuan</h2><p class="muted">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></p></div>
            @include('partials.flash')
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@usaha.com"></label>
            <label>Kata sandi<input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"></label>
            <label class="checkbox"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button class="button button-primary button-block" type="submit">Masuk</button>
        </form>
    </section>
</main>
@endsection
