# HitungCuan

Aplikasi monolit Laravel untuk membantu UMKM menghitung HPP, rekomendasi harga jual, profit per unit, BEP bulanan, dan realisasi laba dari penjualan.

## Fitur

- Autentikasi berbasis session.
- Multi-usaha dengan pemisahan data per usaha.
- Biaya tetap, bahan baku, produk, dan resep.
- Harga bahan per satuan terkecil otomatis.
- Kalkulasi HPP, harga jual, profit, dan BEP di backend.
- Parser resep Gemini berbasis tombol dengan output JSON terstruktur.
- Kuota akun Gratis: satu usaha dan lima pemakaian AI per bulan.
- Akun Premium: multi-usaha, AI tanpa kuota bulanan, catatan penjualan, dan laba riil.
- UUID untuk seluruh data bisnis.

## Menjalankan aplikasi

```bash
composer install
npm install
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Konfigurasi MySQL dan Gemini tersedia di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hitungcuan
DB_USERNAME=root
DB_PASSWORD=

GEMINI_API_KEY=
GEMINI_MODEL=gemini-3.1-flash-lite
```

Tanpa `GEMINI_API_KEY`, seluruh fitur kalkulasi manual tetap berfungsi. Hanya tombol bantuan AI yang akan menampilkan pesan konfigurasi.

## Akun demo Premium

Jalankan data demo:

```bash
php artisan db:seed --class=DemoPremiumSeeder
```

Login menggunakan:

```text
Email: admin@hitungcuan.test
Password: Admin123!
```

Akun ini berisi biaya tetap, sembilan bahan baku, tiga produk beserta resep, dan riwayat penjualan bulan berjalan.

## Mengaktifkan akun Premium

Payment gateway belum dipilih. Kolom dan feature gate sudah siap dihubungkan ke webhook pembayaran. Untuk pengujian lokal:

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email', 'pemilik@usaha.com')->firstOrFail();
$user->update([
    'account_tier' => 'premium',
    'premium_until' => now()->addMonth(),
]);
```

Webhook payment gateway nantinya cukup memperbarui dua kolom tersebut setelah pembayaran tervalidasi di sisi server.

## Verifikasi

```bash
php artisan test
vendor/bin/pint --test
npm run build
```
