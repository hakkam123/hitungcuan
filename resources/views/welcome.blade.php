@extends('layouts.app', ['title' => 'HitungCuan - Kalkulator HPP dan Profit UMKM'])

@section('content')
<div class="landing" data-company-profile>
    <header class="company-header">
        <nav class="company-nav container" aria-label="Navigasi company profile">
            <a class="brand" href="#beranda" aria-label="HitungCuan">
                <span class="brand-mark"><i data-lucide="chart-no-axes-combined"></i></span>
                <span>HitungCuan</span>
            </a>

            <div class="company-nav-links" data-company-nav>
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#simulasi">Simulasi</a>
                <a href="#harga">Harga</a>
                <a href="#tentang">Tentang</a>
            </div>

            <div class="company-nav-actions">
                <a class="button button-secondary company-login" href="{{ route('login') }}">Masuk</a>
                <a class="button button-primary" href="{{ route('register') }}">Mulai gratis</a>
                <button class="icon-button company-menu-button" type="button" data-company-menu aria-label="Buka navigasi">
                    <i data-lucide="menu"></i>
                </button>
            </div>
        </nav>
    </header>

    <main>
        <section class="company-hero" id="beranda">
            <div class="container company-hero-grid">
                <div class="company-hero-copy">
                    <span class="release-badge"><i data-lucide="sparkles"></i>Khusus UMKM Indonesia</span>
                    <h1>Berhenti tebak-tebakan harga. <span>Hitung cuan Anda dengan pasti.</span></h1>
                    <p>Aplikasi kalkulator HPP, resep otomatis berbasis AI, dan analisis titik balik modal yang dirancang untuk pelaku usaha Indonesia. Bebas boncos, tanpa ribet.</p>
                    <div class="company-hero-actions">
                        <a class="button button-primary company-primary-cta" href="{{ route('register') }}">
                            Mulai gratis
                        </a>
                        <a class="button button-secondary" href="#simulasi">
                            Lihat simulasi
                        </a>
                    </div>
                    <div class="company-assurances">
                        <span><i data-lucide="check"></i>Tanpa kartu kredit</span>
                        <span><i data-lucide="check"></i>Setup kurang dari 5 menit</span>
                        <span><i data-lucide="check"></i>Data usaha terpisah</span>
                    </div>
                </div>

                <div class="company-dashboard-preview" aria-label="Pratinjau dashboard HitungCuan">
                    <div class="preview-toolbar">
                        <div><span></span><span></span><span></span></div>
                        <small>Dapur Cuan Nusantara</small>
                    </div>
                    <div class="preview-content">
                        <div class="preview-title">
                            <div><small>Ringkasan produk</small><strong>Seblak Pedas</strong></div>
                            <span>40% margin</span>
                        </div>
                        <div class="preview-metrics">
                            <article><small>Rekomendasi harga</small><strong>Rp18.500</strong><span>Harga jual / porsi</span></article>
                            <article><small>HPP</small><strong>Rp11.100</strong><span>Biaya produksi</span></article>
                            <article><small>Profit</small><strong class="positive">Rp7.400</strong><span>Per porsi</span></article>
                        </div>
                        <div class="preview-chart">
                            <div class="preview-chart-head"><span>Progres break-even</span><strong>68%</strong></div>
                            <div class="preview-chart-canvas">
                                <i></i><i></i><i></i>
                                <svg viewBox="0 0 100 45" preserveAspectRatio="none" aria-hidden="true">
                                    <polygon points="0,45 0,40 15,37 30,31 45,28 60,20 75,16 88,8 100,5 100,45"></polygon>
                                    <polyline points="0,40 15,37 30,31 45,28 60,20 75,16 88,8 100,5"></polyline>
                                </svg>
                            </div>
                            <div class="preview-progress"><span style="width:68%"></span></div>
                            <small>138 dari 203 porsi untuk menutup biaya tetap</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="trust-section" aria-label="Kategori usaha yang didukung">
            <div class="container">
                <p>Dipahami dan dirancang untuk berbagai jenis UMKM</p>
                <div class="trust-categories">
                    <span><i data-lucide="chef-hat"></i>Home Industry Kuliner</span>
                    <span><i data-lucide="shirt"></i>Fashion Brand Lokal</span>
                    <span><i data-lucide="hammer"></i>Kerajinan Tangan</span>
                    <span><i data-lucide="store"></i>Retail & Reseller</span>
                </div>
            </div>
        </section>

        <section class="company-section" id="cara-kerja">
            <div class="container">
                <div class="company-section-heading">
                    <span class="section-label">Cara Kerja</span>
                    <h2>Dari catatan belanja hingga keputusan harga dalam tiga langkah.</h2>
                    <p>Tidak perlu spreadsheet rumit atau formula manual. Masukkan data usaha, susun resep, lalu lihat analisisnya.</p>
                </div>
                <div class="workflow-grid">
                    <article>
                        <span class="workflow-number">01</span>
                        <i data-lucide="database"></i>
                        <h3>Catat struktur biaya</h3>
                        <p>Masukkan bahan baku dan biaya tetap seperti sewa, listrik, gas, atau gaji pegawai.</p>
                    </article>
                    <article>
                        <span class="workflow-number">02</span>
                        <i data-lucide="notebook-tabs"></i>
                        <h3>Susun resep produk</h3>
                        <p>Pilih bahan secara manual atau ceritakan resep dengan bahasa sehari-hari melalui bantuan AI.</p>
                    </article>
                    <article>
                        <span class="workflow-number">03</span>
                        <i data-lucide="chart-spline"></i>
                        <h3>Ambil keputusan</h3>
                        <p>Dapatkan HPP, rekomendasi harga jual, profit per unit, dan target break-even secara otomatis.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="company-section company-section-muted" id="fitur">
            <div class="container">
                <div class="company-section-heading">
                    <span class="section-label">Fitur Utama</span>
                    <h2>Semua yang dibutuhkan untuk memahami angka di balik produk Anda.</h2>
                    <p>Dibangun untuk akurasi finansial tanpa mengorbankan kemudahan penggunaan.</p>
                </div>

                <div class="bento-grid">
                    <article class="bento-card bento-wide">
                        <div class="bento-copy">
                            <span class="bento-icon bento-icon-indigo"><i data-lucide="sparkles"></i></span>
                            <h3>AI Recipe Parser</h3>
                            <p>Tulis resep dalam kalimat santai. Sistem mendeteksi bahan, menormalkan satuan, dan mengubahnya menjadi komposisi terstruktur.</p>
                        </div>
                        <div class="recipe-parser-preview">
                            <div class="recipe-source">
                                <small>Resep Anda</small>
                                <p>“Untuk satu porsi pakai 120 gram kerupuk, satu telur, dan 25 gram bumbu...”</p>
                            </div>
                            <i data-lucide="arrow-right"></i>
                            <div class="recipe-result">
                                <small>Hasil ekstraksi</small>
                                <code><span>Kerupuk</span><b>120 gram</b></code>
                                <code><span>Telur</span><b>1 pcs</b></code>
                                <code><span>Bumbu</span><b>25 gram</b></code>
                            </div>
                        </div>
                    </article>

                    <article class="bento-card">
                        <div class="bento-copy">
                            <span class="bento-icon"><i data-lucide="calculator"></i></span>
                            <h3>Kalkulator HPP otomatis</h3>
                            <p>Harga bahan dikonversi ke gram, ml, atau pcs agar setiap komponen biaya tetap presisi.</p>
                        </div>
                        <div class="unit-price-preview">
                            <small>Tepung Terigu</small>
                            <strong>Rp14<span>/gram</span></strong>
                            <div><span>1.000 gram</span><span>Rp14.000</span></div>
                        </div>
                    </article>

                    <article class="bento-card">
                        <div class="bento-copy">
                            <span class="bento-icon"><i data-lucide="building-2"></i></span>
                            <h3>Multi-usaha</h3>
                            <p>Pisahkan data setiap cabang atau jenis usaha tanpa membuat akun baru.</p>
                        </div>
                        <div class="business-switch-preview">
                            <span class="active"><i data-lucide="store"></i>Dapur Cuan <b>Aktif</b></span>
                            <span><i data-lucide="coffee"></i>Kedai Kopi Pagi</span>
                            <span><i data-lucide="shirt"></i>Studio Apparel</span>
                        </div>
                    </article>

                    <article class="bento-card bento-wide">
                        <div class="bento-copy">
                            <span class="bento-icon bento-icon-emerald"><i data-lucide="chart-no-axes-combined"></i></span>
                            <h3>Live BEP Tracker</h3>
                            <p>Bandingkan laba aktual dengan biaya tetap dan ketahui berapa unit lagi yang perlu dijual untuk mencapai titik balik modal.</p>
                        </div>
                        <div class="bep-feature-preview">
                            <div><small>Laba kumulatif</small><strong>Rp3.420.000</strong></div>
                            <div><small>Target break-even</small><strong>Rp5.000.000</strong></div>
                            <div class="bep-feature-chart">
                                <i></i><i></i>
                                <svg viewBox="0 0 100 36" preserveAspectRatio="none" aria-hidden="true">
                                    <polygon points="0,36 0,32 20,29 38,24 55,19 72,15 88,8 100,5 100,36"></polygon>
                                    <polyline points="0,32 20,29 38,24 55,19 72,15 88,8 100,5"></polyline>
                                </svg>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="company-section simulator-section" id="simulasi">
            <div class="container simulator-grid" data-profit-simulator>
                <div class="simulator-copy">
                    <span class="section-label">Simulasi Cuan</span>
                    <h2>Coba hitung harga jual produk Anda sekarang.</h2>
                    <p>Masukkan estimasi modal bahan untuk satu produk dan target margin. Hasil ini adalah simulasi awal sebelum biaya operasional ikut dihitung.</p>
                    <ul>
                        <li><i data-lucide="check"></i>Perhitungan langsung tanpa login</li>
                        <li><i data-lucide="check"></i>Menggunakan formula margin yang tepat</li>
                        <li><i data-lucide="check"></i>Data tidak disimpan</li>
                    </ul>
                </div>

                <div class="simulator-card">
                    <div class="simulator-form">
                        <label>Modal bahan per produk
                            <div class="money-input"><span>Rp</span><input type="number" min="0" step="500" value="10000" data-simulator-cost></div>
                        </label>
                        <label>Target margin
                            <div class="suffix-input"><input type="number" min="1" max="95" step="1" value="40" data-simulator-margin><span>%</span></div>
                        </label>
                    </div>
                    <div class="simulator-result">
                        <span>Rekomendasi harga jual</span>
                        <strong data-simulator-price>Rp16.667</strong>
                        <div>
                            <span>Estimasi profit <b data-simulator-profit>Rp6.667</b></span>
                            <span>Margin <b data-simulator-margin-output>40%</b></span>
                        </div>
                    </div>
                    <div class="simulator-note">
                        <i data-lucide="info"></i>
                        <p>Mau menghitung biaya listrik, gas, sewa, dan target BEP? Gunakan kalkulasi lengkap HitungCuan.</p>
                    </div>
                    <a class="button button-primary button-block" href="{{ route('register') }}">Hitung lebih lengkap<i data-lucide="arrow-right"></i></a>
                </div>
            </div>
        </section>

        <section class="company-section company-section-muted" id="harga">
            <div class="container">
                <div class="company-section-heading">
                    <span class="section-label">Harga</span>
                    <h2>Mulai gratis. Upgrade ketika usaha Anda membutuhkannya.</h2>
                    <p>Kalkulasi inti tetap tersedia bagi semua pengguna tanpa batas jumlah produk.</p>
                </div>
                <div class="company-pricing-grid">
                    <article class="company-pricing-card">
                        <div><span class="section-label">Free</span><h3>Rp0 <small>/ selamanya</small></h3><p>Untuk satu usaha yang mulai menata harga dan biaya.</p></div>
                        <ul>
                            <li><i data-lucide="check"></i>1 workspace usaha</li>
                            <li><i data-lucide="check"></i>Bahan dan produk tanpa batas</li>
                            <li><i data-lucide="check"></i>Kalkulasi HPP, harga jual, dan BEP</li>
                            <li><i data-lucide="check"></i>5 penggunaan AI per bulan</li>
                        </ul>
                        <a class="button button-secondary button-block" href="{{ route('register') }}">Mulai gratis</a>
                    </article>
                    <article class="company-pricing-card featured">
                        <span class="pricing-recommended">Paling lengkap</span>
                        <div><span class="section-label">Premium</span><h3>Rp49.000 <small>/ bulan</small></h3><p>Untuk pemilik usaha yang ingin mengukur performa aktual.</p></div>
                        <ul>
                            <li><i data-lucide="check"></i>Banyak usaha dan cabang</li>
                            <li><i data-lucide="check"></i>Penggunaan AI tanpa kuota bulanan</li>
                            <li><i data-lucide="check"></i>Catatan penjualan harian</li>
                            <li><i data-lucide="check"></i>Laba riil dan progres break-even</li>
                        </ul>
                        <a class="button button-premium button-block" href="{{ route('register') }}">Coba HitungCuan Premium</a>
                    </article>
                </div>
            </div>
        </section>

        <section class="company-section" id="tentang">
            <div class="container about-grid">
                <div>
                    <span class="section-label">Tentang HitungCuan</span>
                    <h2>Membantu pelaku usaha memahami angka sebelum mengambil keputusan.</h2>
                </div>
                <div>
                    <p>Banyak UMKM memiliki produk yang bagus, tetapi belum memiliki sistem sederhana untuk memahami biaya dan keuntungan sebenarnya. HitungCuan hadir untuk menutup celah tersebut.</p>
                    <p>Kami menggabungkan kalkulasi finansial deterministik dengan bantuan AI pada bagian yang paling memakan waktu: mengubah catatan bahan dan resep menjadi data yang siap dihitung.</p>
                    <div class="about-values">
                        <span><b>Presisi</b><small>Formula transparan dan konsisten</small></span>
                        <span><b>Sederhana</b><small>Dapat digunakan tanpa latar finansial</small></span>
                        <span><b>Relevan</b><small>Dibangun untuk kebutuhan UMKM Indonesia</small></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="company-section faq-section">
            <div class="container faq-grid">
                <div><span class="section-label">Pertanyaan Umum</span><h2>Hal yang sering ditanyakan.</h2><p>Masih ada pertanyaan lain? Hubungi kami melalui email di bagian bawah halaman.</p></div>
                <div class="faq-list">
                    <details open><summary>Apakah HitungCuan cocok untuk usaha selain kuliner?<i data-lucide="chevron-down"></i></summary><p>Ya. Selama produk memiliki komponen bahan atau biaya produksi, HitungCuan dapat digunakan untuk fashion, kerajinan, retail, dan manufaktur kecil.</p></details>
                    <details><summary>Apakah hasil kalkulasi AI menentukan harga jual?<i data-lucide="chevron-down"></i></summary><p>Tidak. AI hanya membantu mengubah teks resep menjadi data terstruktur. Semua kalkulasi HPP, margin, dan BEP dilakukan oleh formula backend yang deterministik.</p></details>
                    <details><summary>Apakah data antar-usaha tercampur?<i data-lucide="chevron-down"></i></summary><p>Tidak. Setiap workspace usaha memiliki biaya, bahan, produk, resep, dan penjualan yang terpisah.</p></details>
                    <details><summary>Apa perbedaan akun Free dan Premium?<i data-lucide="chevron-down"></i></summary><p>Akun Free berfokus pada simulasi HPP untuk satu usaha. Premium menambahkan multi-usaha, catatan penjualan, AI tanpa kuota bulanan, dan analisis laba aktual.</p></details>
                </div>
            </div>
        </section>

        <section class="company-final-cta">
            <div class="container">
                <div>
                    <span class="section-label">Mulai sekarang</span>
                    <h2>Harga yang tepat membuat usaha lebih sehat.</h2>
                    <p>Susun kalkulasi produk pertama Anda dalam waktu kurang dari lima menit.</p>
                </div>
                <a class="button button-primary company-primary-cta" href="{{ route('register') }}">Mulai gratis<i data-lucide="arrow-right"></i></a>
            </div>
        </section>
    </main>

    <footer class="company-footer">
        <div class="container company-footer-grid">
            <div>
                <a class="brand" href="#beranda"><span class="brand-mark"><i data-lucide="chart-no-axes-combined"></i></span><span>HitungCuan</span></a>
                <p>Kalkulator HPP dan profit untuk UMKM Indonesia.</p>
            </div>
            <div><strong>Produk</strong><a href="#fitur">Fitur</a><a href="#simulasi">Simulasi</a><a href="#harga">Harga</a></div>
            <div><strong>Perusahaan</strong><a href="#tentang">Tentang</a><a href="mailto:halo@hitungcuan.test">Kontak</a><a href="#cara-kerja">Cara Kerja</a></div>
            <div><strong>Akun</strong><a href="{{ route('login') }}">Masuk</a><a href="{{ route('register') }}">Daftar</a></div>
        </div>
        <div class="container company-footer-bottom"><span>&copy; {{ date('Y') }} HitungCuan. Seluruh hak cipta dilindungi.</span><span>Dibuat untuk UMKM Indonesia</span></div>
    </footer>
</div>
@endsection
