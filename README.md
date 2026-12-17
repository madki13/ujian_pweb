# Aplikasi Manajemen Perpustakaan

Aplikasi web manajemen perpustakaan berbasis **Laravel 11**, **Livewire 3**, dan **Bootstrap 4.5** untuk mengelola admin, member, kategori, katalog buku, peminjaman, serta pengembalian buku dengan denda otomatis.

## Fitur Utama

- **Autentikasi & Dual Layout:** Login/logout dengan proteksi middleware `auth`, memisahkan layout login (`login.blade.php`) dan dashboard (`app.blade.php`).
- **Dashboard Ringkasan:** Statistik *real-time* jumlah member, buku, peminjaman aktif, dan buku yang sudah dikembalikan.
- **Kelola Admin & Member:** CRUD berbasis modal, validasi Bahasa Indonesia, pencarian *real-time*, pagination Bootstrap (10 data), dan *soft delete*. Menggunakan satu tabel `users` (`jenis`: `admin` | `member`).
- **Kelola Kategori & Buku:** CRUD kategori (`nama`, `deskripsi`) dan buku (`judul`, `kategori_id`, `penulis`, `penerbit`, `isbn`, `tahun`, `jumlah`) dengan relasi *one-to-many*.
- **Peminjaman & Pengembalian:** Tanggal kembali otomatis **+7 hari**, pengecekan keterlambatan otomatis, denda **Rp1.000/hari**, pembaruan status ke `kembali`, dan riwayat pengembalian.

## Tech Stack

- Laravel 11 & Livewire 3 (`withPagination`, `withoutUrlPagination`)
- Bootstrap 4.5
- SQLite (default) atau MySQL/MariaDB
- PHP 8.3+, Composer, Laravel Herd / Artisan Serve

## Struktur Database (Soft Deletes)

- **`users`:** `id`, `nama`, `alamat`, `telepon`, `email` (unique), `password` (nullable, khusus admin), `jenis` (`admin` | `member`)
- **`kategoris`:** `id`, `nama`, `deskripsi`
- **`bukus`:** `id`, `kategori_id` (FK), `judul`, `penulis`, `penerbit`, `isbn`, `tahun`, `jumlah`
- **`pinjams`:** `id`, `user_id` (FK), `buku_id` (FK), `tgl_pinjam`, `tgl_kembali`, `status` (`pinjam` | `kembali`)
- **`pengembalians`:** `id`, `pinjam_id` (FK), `tgl_kembali`, `denda`

## Prasyarat

- PHP >= 8.2 / 8.3
- Composer
- SQLite3 (default) atau MySQL/MariaDB
- *(Opsional)* Laravel Herd / Laragon / XAMPP

## Langkah Instalasi

1. **Clone repositori**
   ```bash
   git clone <url-repositori-anda>
   cd <nama-folder-proyek>
   ```
2. **Install dependensi**
   ```bash
   composer install
   ```
3. **Salin file `.env` & generate key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Siapkan database**
   - **SQLite (default):** Pastikan file `database/database.sqlite` ada, atau jalankan `touch database/database.sqlite`.
   - **MySQL/MariaDB:** Ubah `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di file `.env`.
5. **Jalankan migrasi & seeder admin**
   ```bash
   php artisan migrate
   php artisan db:seed --class=UserSeeder
   ```
   > Gunakan `--class=UserSeeder` agar tidak menjalankan `DatabaseSeeder` bawaan Laravel yang masih memakai kolom `name` (proyek ini memakai `nama`).
6. **Jalankan aplikasi**
   - Via **Laravel Herd:** buka `http://<nama-folder-proyek>.test`
   - Via **Artisan:** jalankan `php artisan serve` lalu buka `http://127.0.0.1:8000`

## Akun Default (Admin)

- **Email:** `admin@gmail.com`
- **Password:** `admin@123`
