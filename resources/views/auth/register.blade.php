@extends('layouts.app', ['title' => 'Daftar - HitungCuan'])

@section('content')
<main class="auth-page">
    <section class="auth-panel">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark"><i data-lucide="chart-no-axes-combined"></i></span><span>HitungCuan</span></a>
        <div class="auth-copy"><span class="page-kicker">Mulai dari data yang benar</span><h1>Bangun fondasi harga yang sehat untuk usaha.</h1><p>Mulai gratis dan tingkatkan fitur saat bisnis Anda berkembang.</p></div>
    </section>
    <section class="auth-form-wrap">
        <form class="auth-form" method="POST" action="{{ route('register.store') }}">
            @csrf
            <div><span class="page-kicker">Akun baru</span><h2>Buat workspace usaha</h2><p class="muted">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p></div>
            @include('partials.flash')
            <div class="form-grid">
                <label>Nama pemilik<input type="text" name="username" value="{{ old('username') }}" required autofocus placeholder="Nama lengkap"></label>
                <label>Nama usaha<input type="text" name="business_name" value="{{ old('business_name') }}" required placeholder="Nama usaha"></label>
            </div>
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@usaha.com"></label>
            <div class="form-grid">
                <label>Kata sandi<input type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter"></label>
                <label>Konfirmasi kata sandi<input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi"></label>
            </div>
            <button class="button button-primary button-block" type="submit">Buat akun</button>
        </form>
    </section>
</main>
@endsection
