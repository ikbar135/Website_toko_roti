# Toko Penjualan Roti Ikbar

Sistem Informasi Penjualan Berbasis Web menggunakan Laravel 12.x dengan Bootstrap dan MySQL.

## Fitur

- ✅ **Database MySQL** dengan minimal 3 tabel yang saling berhubungan (Kategori, Produk, Penjualan)
- ✅ **Menu Navigasi** yang lengkap sesuai kebutuhan sistem
- ✅ **Sistem Login dan Logout** untuk keamanan aplikasi
- ✅ **CRUD Lengkap** untuk semua modul:
  - Input data
  - Menampilkan data
  - Edit data
  - Hapus data
- ✅ **Template Bootstrap** dengan desain yang clean dan modern
- ✅ **Dashboard** dengan statistik ringkas

## Struktur Database

### Tabel Kategoris
- id
- nama_kategori
- deskripsi
- created_at
- updated_at

### Tabel Produks
- id
- kategori_id (Foreign Key ke Kategoris)
- nama_produk
- harga
- stok
- deskripsi
- created_at
- updated_at

### Tabel Penjualans
- id
- user_id (Foreign Key ke Users)
- produk_id (Foreign Key ke Produks)
- jumlah
- total_harga
- tanggal_penjualan
- created_at
- updated_at

## Instalasi

1. Clone repository ini
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
4. Generate application key:
   ```bash
   php artisan key:generate
   ```
5. Konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=username
   DB_PASSWORD=password
   ```
6. Jalankan migrasi:
   ```bash
   php artisan migrate
   ```
7. Buat user default dengan seeder:
   ```bash
   php artisan db:seed
   ```
   Atau jalankan seeder khusus:
   ```bash
   php artisan db:seed --class=UserSeeder
   ```
8. Jalankan server development:
   ```bash
   php artisan serve
   ```
9. Buka browser dan akses: `http://localhost:8000`

## Login Default

- **Email**: admin@ikbar.com
- **Password**: password

*(Pastikan untuk mengubah password setelah login pertama kali)*

## Teknologi yang Digunakan

- **Laravel 12.x** - PHP Framework
- **Bootstrap 5.3** - CSS Framework
- **MySQL** - Database
- **Bootstrap Icons** - Icon Library

## Struktur Menu

1. **Dashboard** - Halaman utama dengan statistik
2. **Kategori** - Manajemen kategori produk
3. **Produk** - Manajemen produk
4. **Penjualan** - Manajemen transaksi penjualan

## Fitur Keamanan

- Sistem autentikasi dengan login/logout
- Middleware auth untuk melindungi semua halaman
- Validasi form input
- CSRF protection

## Kontributor

Dibuat untuk memenuhi tugas Sistem Informasi Berbasis Web.

## Lisensi

Proyek ini dibuat untuk keperluan edukasi.
