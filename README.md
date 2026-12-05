# Paimon Store

## Nama Aplikasi
**Paimon Store**

## Deskripsi Aplikasi
Aplikasi web pemesanan dan pengelolaan jasa joki game gacha (*Genshin Impact*, *Honkai: Star Rail*, dan *Zenless Zone Zero*) berbasis Laravel dan Bootstrap. Pelanggan dapat memilih layanan joki, memantau status pembayaran dan proses pengerjaan secara real-time, serta mengunduh E-Receipt, sementara admin dapat mengelola katalog game, kategori, pricelist, penjoki, dan status pesanan.

## Fitur Utama
* **Autentikasi & Hak Akses:** Register, login, logout, reset password, serta pembatasan akses admin dan customer.
* **Pemesanan & Pembayaran Lokal:** Katalog game dengan tab kategori dan pemilih region/persen, keranjang dinamis, simulasi pembayaran (QRIS, Virtual Account, Gerai), riwayat pesanan, dan E-Receipt setelah pembayaran berhasil.
* **Proses Pesanan Real-Time (`/status-pengerjaan`):** Cek status pesanan via invoice, ketersediaan penjoki, dan stopwatch lama pengerjaan dalam satuan jam.
* **Admin Panel (`/admin`):** Dashboard ringkasan toko, CRUD Game, CRUD Kategori & Layanan (pricelist), serta Kelola Pesanan 5 tahap (`Pending`, `Dibayar`, `Antrian`, `Dikerjakan`, `Selesai`) dengan peringatan otomatis saat penjoki penuh.

## Cara Menjalankan Aplikasi
1. Clone repository dan masuk ke folder project:
   ```bash
   git clone https://github.com/ferdi543/Paimon-Store-Website.git
   cd Paimon-Store-Website
   ```
2. Install dependency PHP:
   ```bash
   composer install
   ```
3. Salin file environment dan generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `paimon_store`, lalu pastikan pengaturan `.env` sesuai (`DB_CONNECTION=mysql`, `DB_DATABASE=paimon_store`, `DB_USERNAME=root`, `DB_PASSWORD=`).
5. Jalankan migrasi, seeder, dan symlink storage:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
6. Jalankan server Laravel:
   ```bash
   php artisan serve
   ```
7. Akses `http://127.0.0.1:8000` di browser.
   * Akun Admin contoh: `admin@paimon.test` / `password`
   * Akun Customer contoh: `user@paimon.test` / `password`

## Teknologi yang Digunakan
* **Backend:** PHP 8.2+, Laravel 12, Laravel Breeze, Eloquent ORM
* **Database:** MySQL
* **Frontend:** Blade Template, Bootstrap 5.3.3, Bootstrap Icons, CSS & JavaScript (`qrcodejs`)
* **Testing:** PHPUnit

## Nama Anggota Kelompok
1. `Muhamad Aditya Wicaksono` — `10124009`
2. `Ferdi` — `10124008`
