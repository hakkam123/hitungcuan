<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'HitungCuan' }}</title>
    <meta name="description" content="Hitung HPP, harga jual, profit, dan BEP usaha dengan lebih mudah.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @auth
        <div class="app-shell" data-app-shell>
            <aside class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <a class="brand" href="{{ route('dashboard') }}">
                        <span class="brand-mark"><i data-lucide="chart-no-axes-combined"></i></span>
                        <span class="brand-label">HitungCuan</span>
                    </a>
                    <button class="icon-button sidebar-collapse" type="button" data-sidebar-collapse aria-label="Ciutkan sidebar">
                        <i data-lucide="panel-left-close"></i>
                    </button>
                </div>

                <div class="business-context">
                    <span class="nav-label">Usaha aktif</span>
                    <a href="{{ route('businesses.index') }}">
                        <span>{{ request()->attributes->get('current_business')?->name }}</span>
                        <i data-lucide="chevrons-up-down"></i>
                    </a>
                </div>

                <nav class="main-nav" aria-label="Navigasi utama">
                    <span class="nav-label">Menu</span>
                    <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" title="Dashboard">
                        <i data-lucide="layout-dashboard"></i><span>Dashboard</span>
                    </a>
                    <a class="{{ request()->routeIs('fixed-costs.*') ? 'active' : '' }}" href="{{ route('fixed-costs.index') }}" title="Biaya Tetap">
                        <i data-lucide="receipt-text"></i><span>Biaya Tetap</span>
                    </a>
                    <a class="{{ request()->routeIs('ingredients.*') ? 'active' : '' }}" href="{{ route('ingredients.index') }}" title="Bahan Baku">
                        <i data-lucide="package"></i><span>Bahan Baku</span>
                    </a>
                    <a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}" title="Produk & Resep">
                        <i data-lucide="notebook-tabs"></i><span>Produk & Resep</span>
                    </a>
                    <a class="{{ request()->routeIs('sales.*', 'pricing') ? 'active' : '' }}" href="{{ auth()->user()->isPremium() ? route('sales.index') : route('pricing') }}" title="Analisis Premium">
                        <i data-lucide="chart-spline"></i><span>Analisis Premium</span>
                    </a>
                </nav>

                <div class="sidebar-user">
                    <span class="user-avatar">{{ strtoupper(substr(auth()->user()->username, 0, 1)) }}</span>
                    <div class="user-copy">
                        <strong>{{ auth()->user()->username }}</strong>
                        <span class="tier-badge">{{ auth()->user()->isPremium() ? 'Premium' : 'Free' }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="icon-button" type="submit" title="Keluar" aria-label="Keluar">
                            <i data-lucide="log-out"></i>
                        </button>
                    </form>
                </div>
            </aside>

            <main class="main-content">
                <header class="mobile-header">
                    <button class="icon-button" type="button" data-sidebar-toggle aria-label="Buka menu">
                        <i data-lucide="menu"></i>
                    </button>
                    <a class="brand" href="{{ route('dashboard') }}">
                        <span class="brand-mark"><i data-lucide="chart-no-axes-combined"></i></span>
                        <span>HitungCuan</span>
                    </a>
                </header>
                <div class="page">
                    @include('partials.flash')
                    @yield('content')
                </div>
            </main>
        </div>
    @else
        @yield('content')
    @endauth
</body>
</html>
