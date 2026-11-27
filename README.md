# Warung Sembakoci (Toko SBC)

**Warung Sembakoci** adalah aplikasi web e-commerce warung sembako dan toko kelontong online berbasis **Laravel** untuk melayani pemesanan kebutuhan pokok harian warga di kawasan Cileungsi Indah dan sekitarnya, lengkap dengan manajemen keranjang berbasis session, proses checkout transaksional, penyimpanan pesanan ke database, dan integrasi konfirmasi pesanan melalui WhatsApp.

---

## Fitur Utama

- **Beranda Dinamis (`/`)**
  - Menampilkan foto identitas asli Warung Sembakoci (Toko SBC), 3 produk pilihan (`PRODUK YANG LAGI VIRAL`) langsung dari database, dan ringkasan profil warung.
- **Katalog Produk (`/belanja`)**
  - Menampilkan **30 produk** kemasan khas warung sembako/minimarket Indonesia yang dikelompokkan dalam **3 kategori**:
    - **Sembako Pokok** (11 produk)
    - **Bumbu & Makanan** (12 produk)
    - **Kebutuhan Rumah Tangga** (7 produk)
  - Setiap produk dilengkapi foto asli kemasan produk lokal di `public/images/products/*.png` dan format harga Rupiah (`IDR`).
- **Keranjang Belanja Berbasis Session (`/keranjang`)**
  - Dikelola melalui `App\Services\CartService` menggunakan `session('cart')`.
  - Validasi stok tersedia, proteksi terhadap produk non-aktif, dan perhitungan harga **selalu** diambil ulang dari database (anti manipulasi harga dari sisi klien).
  - Indikator jumlah item keranjang real-time pada navbar.
- **Checkout & Penyimpanan Pesanan (`/checkout`, `/pesanan/sukses/{order_code}`)**
  - Formulir data pelanggan (`nama`, `nomor`, `alamat`, `pesan` opsional) dan pilihan metode pembayaran (`DANA`, `GoPay`, `OVO`, `COD`).
  - Proses checkout menggunakan `DB::transaction` dengan `lockForUpdate()` untuk validasi stok, pembuatan kode pesanan unik (`SBC-YYYYMMDD-...`), penyimpanan ke tabel `orders` & `order_items`, pengurangan stok produk, serta pengosongan keranjang otomatis saat berhasil.
  - Halaman konfirmasi pesanan menggunakan `order_code` dan menyediakan tombol kirim rincian pesanan otomatis ke WhatsApp penjual (`WHATSAPP_ADMIN_NUMBER`).
- **Halaman Informasi**
  - `/pelayanan` — Informasi layanan pengantaran & jam operasional.
  - `/tentang-kami` — Profil dan visi misi Warung Sembakoci.
  - `/kontak` — Informasi kontak dan lokasi warung.

---

## Teknologi yang Digunakan

- **Backend:** PHP `^8.3`, Laravel `^13.17`, Eloquent ORM
- **Database:** SQLite (`database/database.sqlite`)
- **Frontend:** Blade Template, Tailwind CSS `^4.0`, Vite `^8.0`, Source Serif Pro
- **Pengujian:** PHPUnit `^12.5`

---

## Struktur Proyek Penting

```text
app/
├── Http/Controllers/
│   ├── PageController.php        # Halaman publik & katalog (/belanja)
│   ├── CartController.php        # Operasi keranjang (add, update, remove, clear)
│   └── CheckoutController.php    # Proses checkout, DB transaction, & konfirmasi WA
├── Models/
│   ├── Category.php              # Kategori produk (scope active, relasi products)
│   ├── Product.php               # Produk (scope active, formatted_price, relasi category)
│   ├── Order.php                 # Pesanan pelanggan & formatted totals
│   └── OrderItem.php             # Item rincian pesanan
└── Services/
    └── CartService.php           # Logika keranjang berbasis session & validasi stok

database/
├── migrations/                   # Tabel categories, products, orders, order_items
└── seeders/
    ├── CategorySeeder.php        # 3 kategori utama
    └── ProductSeeder.php         # 30 produk warung sembako & toko kelontong

public/images/
├── warung-hero.jpg               # Foto identitas warung (beranda)
├── warung-toko.jpg               # Foto identitas warung (tentang kami & kontak)
└── products/*.png                # 30 foto asli produk warung/minimarket

resources/views/
├── components/
│   ├── layouts/app.blade.php     # Layout utama
│   ├── navbar.blade.php          # Navigasi & indikator jumlah keranjang
│   └── product-card.blade.php    # Komponen kartu produk modular
└── pages/                        # home, belanja, pelayanan, keranjang, checkout,
                                  # order-success, tentang-kami, kontak
```

---

## Cara Menjalankan Proyek

### 1. Prasyarat
- PHP `>= 8.3` (dengan ekstensi `pdo_sqlite`, `sqlite3`, `gd`, `zip`)
- Composer
- Node.js & npm

### 2. Instalasi & Konfigurasi
1. Clone atau masuk ke direktori proyek:
   ```bash
   cd c:\laragon\www\warung
   ```
2. Install dependensi PHP dan JavaScript:
   ```bash
   composer install
   npm install
   ```
3. Salin file konfigurasi `.env` dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Atur nomor WhatsApp admin pada file `.env` (opsional, untuk tombol kirim pesanan ke WhatsApp):
   ```env
   WHATSAPP_ADMIN_NUMBER=081234567890
   ```
5. Siapkan database SQLite, jalankan migrasi, dan isi data awal:
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```
6. Build aset frontend:
   ```bash
   npm run build
   ```
7. Jalankan server lokal (atau akses via Laragon `http://warung.test`):
   ```bash
   php artisan serve
   ```

---

## Pengujian (Testing)

Seluruh fitur utama (model, katalog, keranjang, checkout, transaksi stok, dan tautan WhatsApp) tercakup dalam suite pengujian PHPUnit:

```bash
php vendor/bin/phpunit --testdox
```

Suite pengujian saat ini mencakup:
- `Tests\Feature\CategoryProductModelTest` — Relasi model, type casts, dan seeding data.
- `Tests\Feature\HomepageAndCatalogTest` — Beranda, katalog `/belanja`, filter produk aktif, dan akses rute.
- `Tests\Feature\CartTest` — Tambah/ubah/hapus item keranjang, validasi stok, dan proteksi harga.
- `Tests\Feature\CheckoutOrderTest` — Validasi checkout, `DB::transaction`, pengurangan stok, pembersihan keranjang, halaman sukses, dan generator tautan WhatsApp.
