# DOKUMEN SERAH TERIMA PENGEMBANGAN (DEVELOPER HANDOVER)
## Proyek: Warung (Sembakoci) — Platform E-Commerce Sembako Modern

Dokumen ini disusun untuk pengembang (developer) yang melanjutkan pengembangan proyek **Warung (Sembakoci)**. Seluruh informasi di dalam dokumen ini telah diverifikasi langsung terhadap kode sumber riil (*source code*), konfigurasi lingkungan, skema basis data, dan hasil pengujian PHPUnit pada repositori lokal.

---

## 1. Gambaran Umum Proyek (Project Overview)

### 1.1 Apa itu Warung (Sembakoci)?
**Warung (Sembakoci)** adalah aplikasi web *e-commerce* berbasis katalog dan keranjang belanja yang dirancang khusus untuk memfasilitasi transaksi pemesanan kebutuhan bahan pokok (sembako) dan barang harian secara digital, cepat, dan transparan. Proyek ini memodernisasi cara kerja warung sembako konvensional menjadi toko daring lokal yang rapi tanpa menghilangkan kemudahan berbelanja bagi warga sekitar.

### 1.2 Tujuan Aplikasi
- Menyediakan katalog barang sembako yang selalu terbarui (*up-to-date*) dengan informasi harga, satuan kemasan, dan ketersediaan stok riil.
- Menggantikan pencatatan pesanan manual yang rentan salah hitung melalui fitur keranjang belanja berbasis sesi yang menghitung subtotal dan total belanja secara otomatis dan akurat.
- Memastikan integritas data harga sehingga pesanan pelanggan selalu mengacu pada harga resmi di basis data (mencegah manipulasi harga dari sisi *client/browser*).
- Menjamin pengurangan stok produk yang aman dan atomik menggunakan *database transaction* dan *locking*.
- Menyiapkan alur transaksi pemesanan ringkas menuju proses *checkout*, penyimpanan transaksi (*order*), dan konfirmasi via tautan pesan instan (WhatsApp).

### 1.3 Fitur Utama yang Telah Ada
1. **Beranda Interaktif (`/`):** Menampilkan *hero section* dengan foto riil identitas warung (Toko SBC), produk viral/unggulan yang ditarik dinamis dari basis data, serta ringkasan layanan belanja.
2. **Katalog Produk Terstruktur (`/belanja`):** Menampilkan daftar 30 item produk sembako dan kebutuhan harian dengan harga pasaran riil dan foto produk masing-masing yang sesuai kategori (Sembako Pokok, Bumbu & Makanan, Kebutuhan Rumah Tangga).
3. **Komponen Kartu Produk Modular (`product-card`):** Mendukung tata letak *viral* dan *default*, menampilkan foto asli masing-masing produk, nama, satuan, harga terformat (IDR), kontrol penyesuaian kuantitas (*stepper*), serta form penambahan ke keranjang belanja.
4. **Keranjang Belanja Sesi (`/keranjang`):** Pengelolaan keranjang berbasis sesi (`session('cart')`) tanpa membebani tabel database sementara, dilengkapi validasi stok, penanganan item tidak aktif secara otomatis, perhitungan subtotal/total rupiah, dan tampilan kondisi kosong (*empty state*).
5. **Indikator Jumlah Item Navbar:** Menampilkan lencana (*badge*) total kuantitas produk di keranjang secara *real-time* di bilah navigasi desktop dan mobile, bebas dari ParseError.
6. **Halaman Checkout Dinamis (`/checkout`):** Mengambil data keranjang riil dari `session('cart')`, menampilkan daftar belanja, subtotal, ongkos kirim (flat IDR 500), dan total pembayaran secara dinamis. Dilengkapi validasi formulir pelanggan (nama, nomor WA, alamat, catatan, metode pembayaran).
7. **Penyimpanan Pesanan Atomik (`POST /checkout`):** Dijalankan dalam `DB::transaction()` dengan proteksi manipulasi harga, penguncian stok (`lockForUpdate()`), pengurangan stok otomatis di tabel `products`, pembuatan kode pesanan unik (`SBC-YYYYMMDD-XXXXX`), penyimpanan snapshot nama & harga barang pada `order_items`, serta pengosongan sesi keranjang setelah sukses.
8. **Halaman Konfirmasi Pesanan (`/pesanan/sukses/{order_code}`):** Menampilkan rincian lengkap pesanan yang tersimpan di basis data secara aman tanpa mengekspos ID internal sekuensial.
9. **Integrasi Tautan WhatsApp:** Tombol otomatis untuk menghubungi penjual via `https://wa.me/{nomor}?text={pesan}` yang menyusun nomor pesanan, nama pembeli, daftar item belanja, subtotal, ongkir, dan total pembayaran secara terstruktur.
10. **Halaman Informasi Statis:** Halaman Pelayanan (`/pelayanan`), Tentang Kami (`/tentang-kami`), dan Kontak (`/kontak`).

### 1.4 Teknologi Utama
- **Backend Framework:** Laravel 13.x (PHP 8.3 / 8.5)
- **Frontend Engine:** Laravel Blade Templating, Tailwind CSS v4, Vanilla JavaScript
- **Build Tool:** Vite 8.x (`@tailwindcss/vite`)
- **Database Engine:** SQLite 3.x
- **Test Framework:** PHPUnit 12.x

### 1.5 Tahapan Pengembangan Saat Ini
Proyek telah menyelesaikan:
- **Milestone 1:** Fondasi Basis Data (Category & Product).
- **Milestone 2:** Katalog & Beranda Dinamis.
- **Milestone 3:** Keranjang Belanja Berbasis Sesi & Indikator Navbar.
- **Milestone 4:** Checkout Dinamis, Penyimpanan Pesanan (*Order & OrderItem*), Pengurangan Stok Atomik, Halaman Konfirmasi Pesanan, dan Integrasi Tautan WhatsApp.

Tahap berikutnya yang siap diimplementasikan adalah **Milestone 5** (Integrasi Pembayaran Digital / Payment Gateway sungguhan & Dashboard Manajemen Pesanan Admin).

---

## 2. Riwayat Pengembangan (Development History)

1. **Milestone 1: Category & Product Database Foundation**
   - Pembuatan skema migrasi `categories` dan `products` pada basis data SQLite.
   - Pembuatan model Eloquent `Category` dan `Product` lengkap dengan *attribute casting*, relasi, *query scopes* `active()`, dan *accessor* format harga Rupiah.
   - Pembuatan seeder (`CategorySeeder`, `ProductSeeder`) berisi 3 kategori utama dan 10 produk bahan pokok.
   - Pembuatan unit/feature test: `CategoryProductModelTest.php` (5 test lolos).

2. **Milestone 2: Dynamic Homepage & Product Catalog**
   - Pengubahan kontroler `PageController` agar mengambil produk aktif dari basis data.
   - Tampilan Beranda (`home.blade.php`) terhubung dinamis menampilkan 3 produk viral teratas.
   - Tampilan Belanja (`belanja.blade.php`) terhubung dinamis menampilkan kategori sembako dan produk lainnya.
   - Integrasi komponen `product-card.blade.php` dengan model data.
   - Pembuatan feature test: `HomepageAndCatalogTest.php` (5 test lolos).

3. **Milestone 3: Session-Based Shopping Cart**
   - Implementasi `CartService` untuk mengenkapsulasi seluruh manipulasi keranjang di dalam `session('cart')`.
   - Implementasi `CartController` dengan rute RESTful (`GET /keranjang`, `POST /keranjang`, `PATCH /keranjang/{product}`, `DELETE /keranjang/{product}`, `DELETE /keranjang`).
   - Implementasi View Composer pada `AppServiceProvider` untuk membagikan variabel `$cartCount` secara global ke navbar.
   - Pembaruan tampilan `keranjang.blade.php` dengan daftar dinamis, kontrol kuantitas, subtotal, tombol hapus, dan *empty state*.
   - Pembuatan feature test: `CartTest.php` (10 test lolos).

4. **Milestone 4: Checkout, Order Storage, Stock Locking & WhatsApp Integration**
   - Perbaikan dan stabilisasi sintaks indikator keranjang pada `navbar.blade.php`.
   - Pembuatan skema migrasi tabel `orders` dan `order_items`.
   - Pembuatan model Eloquent `Order` dan `OrderItem` dengan relasi, attribute casting, dan accessor format Rupiah.
   - Implementasi `CheckoutController` untuk menangani alur checkout dinamis, validasi data pelanggan, transaksi basis data (`DB::transaction`) dengan `lockForUpdate()`, pembuatan kode pesanan unik `order_code`, snapshot nama & harga item, pembaruan stok fisik produk, dan pengosongan keranjang.
   - Pembaruan view `checkout.blade.php` yang terhubung langsung dengan `CartService`, form dengan proteksi CSRF, pemetaan error validasi, dan pilihan pembayaran (DANA, GoPay, OVO, COD).
   - Pembuatan view `order-success.blade.php` untuk menampilkan bukti pemesanan aman dan tombol tautan WhatsApp dinamis.
   - Konfigurasi variabel lingkungan `WHATSAPP_ADMIN_NUMBER` pada `config/services.php`, `.env`, dan `.env.example`.
   - Pembuatan feature test: `tests/Feature/CheckoutOrderTest.php` (11 test baru lolos, total suite 33 test lolos 100%).

---

## 3. Tech Stack dan Lingkungan Pengembangan

### 3.1 Spesifikasi Perangkat Lunak
- **PHP:** `8.3.30` (Laragon: `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`)
- **Laravel Framework:** `13.42.0`
- **Node.js:** `v22.22.0` (Laragon: `C:\laragon\bin\nodejs\node-v22\node.exe`)
- **NPM:** `10.9.4` (Laragon: `C:\laragon\bin\nodejs\node-v22\npm.cmd`)
- **Vite:** `8.3.8` (menggunakan `@tailwindcss/vite: ^4.0.0`)
- **Database Engine:** SQLite 3.x
- **Web Server Lokal:** Laragon (Apache/Nginx) atau CLI `php artisan serve`

### 3.2 Ketergantungan Ekosistem (Dependencies)
- **Composer (`composer.json`):**
  - `php: ^8.3`
  - `laravel/framework: ^13.17`
  - `laravel/tinker: ^3.0`
  - Dev: `phpunit/phpunit: ^12.5.12`, `mockery/mockery: ^1.6`, `fakerphp/faker: ^1.23`, `laravel/pint: ^1.27`
- **NPM (`package.json`):**
  - `@tailwindcss/vite: ^4.0.0`
  - `tailwindcss: ^4.0.0`
  - `laravel-vite-plugin: ^3.1`
  - `vite: ^8.0.0`

### 3.3 Variabel Lingkungan Baru (`.env` dan `.env.example`)
Tambahan konfigurasi integrasi:
```dotenv
# WhatsApp Integration (Format nomor internasional tanpa tanda +, contoh: 6281234567890 atau 081234567890)
WHATSAPP_ADMIN_NUMBER=
```
Dihubungkan ke konfigurasi Laravel pada `config/services.php`:
```php
'whatsapp' => [
    'admin_number' => env('WHATSAPP_ADMIN_NUMBER', ''),
],
```

---

## 4. Struktur Proyek Terkini (Project Structure)

```text
C:\laragon\www\warung
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php        # Base controller kelas induk
│   │       ├── PageController.php    # Mengelola halaman publik & katalog
│   │       ├── CartController.php    # Mengelola operasi keranjang belanja
│   │       └── CheckoutController.php# Mengelola proses checkout, pesanan & sukses
│   ├── Models/
│   │   ├── Category.php              # Model kategori produk
│   │   ├── Product.php               # Model data produk sembako
│   │   ├── Order.php                 # Model pesanan transaksi
│   │   ├── OrderItem.php             # Model rincian barang per pesanan
│   │   └── User.php                  # Model pengguna standar Laravel
│   ├── Providers/
│   │   └── AppServiceProvider.php    # View Composer untuk badge keranjang di navbar
│   └── Services/
│       └── CartService.php           # Logika bisnis keranjang (session, validasi stok, total)
├── config/
│   ├── app.php
│   ├── database.php
│   └── services.php                  # Konfigurasi WhatsApp admin number
├── database/
│   ├── database.sqlite               # Basis data SQLite lokal
│   ├── migrations/
│   │   ├── ..._create_categories_table.php
│   │   ├── ..._create_products_table.php
│   │   ├── 2026_11_24_100000_create_orders_table.php       # Skema tabel orders
│   │   └── 2026_11_24_100001_create_order_items_table.php  # Skema tabel order_items
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── CategorySeeder.php
│       └── ProductSeeder.php
├── resources/
│   ├── css/
│   │   └── app.css                   # Konfigurasi Tailwind CSS v4 (@theme & komponen custom)
│   ├── js/
│   │   └── app.js                    # Script JS kontrol kuantitas & menu mobile
│   └── views/
│       ├── components/
│       │   ├── navbar.blade.php      # Bilah navigasi + badge jumlah item keranjang
│       │   ├── footer.blade.php      # Footer aplikasi
│       │   └── product-card.blade.php# Kartu produk dinamis (stepper kuantitas & add-to-cart)
│       ├── layouts/
│       │   └── app.blade.php         # Layout utama Blade + pesan flash alert
│       └── pages/
│           ├── home.blade.php        # Halaman utama / beranda
│           ├── belanja.blade.php     # Halaman katalog produk
│           ├── keranjang.blade.php   # Halaman keranjang belanja
│           ├── checkout.blade.php    # Halaman checkout dinamis
│           ├── order-success.blade.php# Halaman konfirmasi pesanan & tombol WhatsApp
│           ├── pelayanan.blade.php   # Halaman pelayanan statis
│           ├── tentang-kami.blade.php# Halaman tentang kami statis
│           └── kontak.blade.php      # Halaman kontak statis
├── routes/
│   └── web.php                       # Seluruh pemetaan rute web
└── tests/
    └── Feature/
        ├── CategoryProductModelTest.php # Pengujian model & basis data
        ├── HomepageAndCatalogTest.php   # Pengujian beranda & katalog
        ├── CartTest.php                 # Pengujian menyeluruh alur keranjang
        └── CheckoutOrderTest.php        # Pengujian menyeluruh checkout & orders (11 test)
```

---

## 5. Arsitektur Basis Data (Database Architecture)

### 5.1 Skema Tabel

#### 1. Tabel `categories`
- `id` (BIGINT, Primary Key)
- `name` (VARCHAR): Nama kategori.
- `slug` (VARCHAR, Unique): Slug ramah URL.
- `description` (TEXT, Nullable): Deskripsi.
- `is_active` (BOOLEAN, Default: `true`): Status keaktifan.
- `timestamps`

#### 2. Tabel `products`
- `id` (BIGINT, Primary Key)
- `category_id` (BIGINT, Foreign Key): Terhubung ke `categories.id` (`cascadeOnDelete()`).
- `name` (VARCHAR): Nama produk.
- `slug` (VARCHAR, Unique): Slug unik produk.
- `description` (TEXT, Nullable): Deskripsi barang.
- `price` (UNSIGNED INTEGER): Harga jual produk dalam Rupiah bulat (disesuaikan dengan harga pasaran riil).
- `unit` (VARCHAR, Default: `'pcs'`): Satuan kemasan (liter, kg, pcs, botol, pack, renteng, kaleng).
- `stock` (UNSIGNED INTEGER, Default: `0`): Jumlah stok gudang tersedia.
- `image_path` (VARCHAR, Nullable): Jalur relatif aset gambar produk (30 produk memiliki foto produk masing-masing di direktori `public/images/products/`).
- `is_active` (BOOLEAN, Default: `true`): Penanda keaktifan produk.
- `timestamps`

#### 3. Tabel `orders` (Baru pada Milestone 4)
Menyimpan ringkasan setiap transaksi pemesanan:
- `id` (BIGINT, Primary Key)
- `order_code` (VARCHAR, Unique): Kode unik pesanan untuk akses publik aman (contoh: `SBC-20261124-7X9AB`).
- `customer_name` (VARCHAR): Nama lengkap pemesan.
- `customer_phone` (VARCHAR): Nomor WhatsApp pemesan.
- `shipping_address` (TEXT): Alamat lengkap pengiriman barang.
- `notes` (TEXT, Nullable): Catatan tambahan pelanggan untuk pesanan.
- `payment_method` (VARCHAR, Default: `'dana'`): Metode pembayaran (`dana`, `gopay`, `ovo`, `cod`).
- `status` (VARCHAR, Default: `'pending'`): Status siklus pesanan (`pending`, `confirmed`, `processing`, `completed`, `cancelled`).
- `subtotal` (UNSIGNED INTEGER): Total belanja barang sebelum ongkir.
- `shipping_cost` (UNSIGNED INTEGER, Default: `500`): Biaya pengiriman lokal flat.
- `total_amount` (UNSIGNED INTEGER): Total akhir pembayaran (`subtotal + shipping_cost`).
- `timestamps`

#### 4. Tabel `order_items` (Baru pada Milestone 4)
Menyimpan rincian setiap item barang yang dibeli:
- `id` (BIGINT, Primary Key)
- `order_id` (BIGINT, Foreign Key): Terhubung ke `orders.id` (`cascadeOnDelete()`).
- `product_id` (BIGINT, Foreign Key, Nullable): Terhubung ke `products.id` (`nullOnDelete()`), menjaga integritas riwayat pesanan meskipun produk master dihapus di masa depan.
- `product_name` (VARCHAR): *Snapshot* nama produk saat transaksi terjadi.
- `price` (UNSIGNED INTEGER): *Snapshot* harga produk per unit saat transaksi terjadi.
- `quantity` (UNSIGNED INTEGER): Jumlah unit yang dibeli.
- `subtotal` (UNSIGNED INTEGER): Subtotal item (`price * quantity`).
- `timestamps`

### 5.2 Relasi Antar Model
- `Order` -> `OrderItem`: *One-to-Many* (`$order->items()`).
- `OrderItem` -> `Order`: *Belongs-To* (`$orderItem->order()`).
- `OrderItem` -> `Product`: *Belongs-To* (`$orderItem->product()`).
- `Category` -> `Product`: *One-to-Many* (`$category->products()`).
- `Product` -> `Category`: *Belongs-To* (`$product->category()`).

---

## 6. Rute dan Pengendali (Routes & Controllers)

| HTTP Method | URI | Nama Rute | Controller Action | Deskripsi & Tujuan |
|---|---|---|---|---|
| `GET` | `/` | `home` | `PageController@home` | Menampilkan beranda dan produk viral |
| `GET` | `/belanja` | `belanja` | `PageController@belanja` | Menampilkan katalog produk per kategori |
| `GET` | `/pelayanan` | `pelayanan` | `PageController@pelayanan` | Halaman statis informasi pelayanan |
| `GET` | `/tentang-kami`| `tentang-kami` | `PageController@tentangKami` | Halaman statis profil toko |
| `GET` | `/kontak` | `kontak` | `PageController@kontak` | Halaman statis informasi kontak warung |
| `GET` | `/keranjang` | `keranjang` | `CartController@index` | Menampilkan rincian isi keranjang belanja |
| `POST` | `/keranjang` | `cart.add` | `CartController@add` | Menambahkan produk dan kuantitas ke keranjang |
| `PATCH` | `/keranjang/{product}` | `cart.update` | `CartController@update` | Mengubah kuantitas item (tambah/kurang) |
| `DELETE` | `/keranjang/{product}` | `cart.remove` | `CartController@remove` | Menghapus satu produk spesifik dari keranjang |
| `DELETE` | `/keranjang` | `cart.clear` | `CartController@clear` | Mengosongkan seluruh isi keranjang belanja |
| `GET` | `/checkout` | `checkout` | `CheckoutController@index` | Menampilkan formulir checkout & rincian dinamis |
| `POST` | `/checkout` | `checkout.store` | `CheckoutController@store` | Menyimpan pesanan dalam transaksi atomik |
| `GET` | `/pesanan/sukses/{order_code}` | `order.success` | `CheckoutController@success` | Halaman konfirmasi pesanan & tombol WhatsApp |
| `GET` | `/up` | - | `HealthCheck` | Health check bawaan Laravel |

---

## 7. Alur Transaksi & Keamanan (Order Transaction & Security)

Proses pemesanan pada `CheckoutController@store` menerapkan standar keamanan tinggi:
1. **Validasi Formulir:** Memastikan nama, nomor telepon, alamat, dan metode pembayaran valid di sisi server.
2. **Validasi Sesi Keranjang:** Menolak proses jika keranjang kosong.
3. **Database Transaction (`DB::transaction`):** Seluruh proses penyimpanan dibungkus transaksi basis data untuk menjamin atomisitas (ACID).
4. **Pencegahan Overselling & Race Condition:** Produk dimuat ulang dari database menggunakan klausul `lockForUpdate()`.
5. **Integritas Harga:** Harga tidak diambil dari form client, melainkan dihitung ulang murni dari nilai kolom `products.price` di database.
6. **Validasi Ketersediaan & Stok:** Memverifikasi produk masih aktif dan stok fisik mencukupi. Jika stok kurang, exception dilempar, database otomatis di-rollback, dan keranjang pelanggan tetap utuh.
7. **Pengurangan Stok:** Stok produk dikurangi secara atomik menggunakan `$product->decrement('stock', $qty)`.
8. **Pengosongan Keranjang:** `session('cart')` hanya dikosongkan setelah seluruh record pesanan dan item berhasil disimpan tanpa error.
9. **Identitas Publik Unik (`order_code`):** Pelanggan tidak dapat mengintip pesanan pelanggan lain hanya dengan mengubah angka ID sekuensial (URL menggunakan format aman `SBC-YYYYMMDD-XXXXX`).

---

## 8. Pengujian dan Verifikasi (Testing Verification)

### 8.1 Ringkasan Pengujian
Aplikasi kini memiliki 5 file pengujian di folder `tests/Feature/`:
1. `CategoryProductModelTest.php` (5 test)
2. `HomepageAndCatalogTest.php` (5 test)
3. `CartTest.php` (10 test)
4. `CheckoutOrderTest.php` (11 test baru)
5. `ExampleTest.php` (2 test smoke bawaan)

**Hasil Verifikasi PHPUnit:**
```text
OK (33 tests, 134 assertions) - Passed 100%
```

### 8.2 Cara Menjalankan Migrasi dan Pengujian
```bash
# Menjalankan migrasi baru dengan aman (jangan gunakan migrate:fresh):
php artisan migrate

# Kompilasi aset Vite:
npm run build

# Menjalankan seluruh pengujian:
php vendor/bin/phpunit
# Atau spesifik pengujian checkout:
php vendor/bin/phpunit tests/Feature/CheckoutOrderTest.php
```

---

## 9. Rekomendasi Langkah Pengembangan Selanjutnya (Milestone 5 Roadmap)

1. **Integrasi Payment Gateway Sungguhan:**
   - Menghubungkan sistem dengan Midtrans / Xendit / Tripay untuk pembayaran otomatis via QRIS, Virtual Account, dan E-Wallet.
   - Menyediakan webhook callback handler untuk memperbarui status pesanan dari `pending` ke `confirmed`/`paid`.
2. **Dashboard Manajemen Pesanan Pengelola (Admin Panel):**
   - Halaman daftar pesanan masuk dengan filter status (`pending`, `confirmed`, `delivered`, `cancelled`).
   - Tombol cetak struk pesanan / invoice pengiriman.
   - Manajemen produk dan stok masuk (restock).
3. **Penyimpanan Keranjang Pengguna Terdaftar (Persistent Cart):**
   - Opsi migrasi keranjang sesi ke tabel `cart_items` saat pengguna melakukan login akun.
4. **Notifikasi Otomatis WhatsApp Webhook / SMS Gateway:**
   - Pengiriman pesan WhatsApp konfirmasi secara otomatis ke nomor pelanggan tanpa harus menekan tombol manual.

---
*Dokumen ini diperbarui secara komprehensif pada Milestone 4.*
