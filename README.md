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
- MySQL/MariaDB (Laragon/XAMPP) atau SQLite (default Laravel 11)
- PHP 8.2 / 8.3+, Composer

## Struktur Database (Soft Deletes)

- **`users`:** `id`, `nama`, `alamat`, `telepon`, `email` (unique), `password` (nullable, khusus admin), `jenis` (`admin` | `member`)
- **`kategoris`:** `id`, `nama`, `deskripsi`
- **`bukus`:** `id`, `kategori_id` (FK), `judul`, `penulis`, `penerbit`, `isbn`, `tahun`, `jumlah`
- **`pinjams`:** `id`, `user_id` (FK), `buku_id` (FK), `tgl_pinjam`, `tgl_kembali`, `status` (`pinjam` | `kembali`)
- **`pengembalians`:** `id`, `pinjam_id` (FK), `tgl_kembali`, `denda`

## Prasyarat

- PHP >= 8.2 / 8.3
- Composer
- Laragon atau XAMPP (MySQL/MariaDB) atau SQLite3
- Git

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
4. **Siapkan & Sambungkan Database**

   **Opsi A: Menggunakan MySQL / MariaDB (Laragon / XAMPP)**
   1. Jalankan **Apache/Nginx** dan **MySQL** di Laragon atau XAMPP Control Panel.
   2. Buka `http://localhost/phpmyadmin` di browser (atau klik **Database** / HeidiSQL di Laragon).
   3. Buat database baru (klik **New** / **Baru**), beri nama misalnya `ujian_pweb`, lalu klik **Create**.
   4. Buka file **`.env`** di folder proyek, lalu cari dan ubah bagian `DB_*` menjadi seperti berikut:
      ```env
      DB_CONNECTION=mysql
      DB_HOST=127.0.0.1
      DB_PORT=3306
      DB_DATABASE=ujian_pweb
      DB_USERNAME=root
      DB_PASSWORD=
      ```
      *(Kosongkan `DB_PASSWORD=` jika MySQL Laragon/XAMPP kamu tidak menggunakan password).*

   **Opsi B: Menggunakan SQLite (default Laravel 11)**
   1. Pastikan file `database/database.sqlite` ada. Jika belum, buat lewat terminal:
      - Windows CMD: `type nul > database\database.sqlite`
      - Git Bash / macOS / Linux: `touch database/database.sqlite`
   2. Di file **`.env`**, pastikan tertulis:
      ```env
      DB_CONNECTION=sqlite
      ```
      *(Beri tanda `#` di depan baris `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` agar tidak bentrok).*

5. **Jalankan migrasi & seeder admin**
   ```bash
   php artisan migrate
   php artisan db:seed --class=UserSeeder
   ```
   > **Catatan:** Gunakan `--class=UserSeeder` agar tidak menjalankan `DatabaseSeeder` bawaan Laravel yang masih memakai kolom `name` (proyek ini memakai kolom `nama`).

6. **Jalankan aplikasi**
   ```bash
   php artisan serve
   ```
   Lalu buka `http://127.0.0.1:8000` di browser *(atau jika memakai Laragon, bisa langsung akses `http://<nama-folder-proyek>.test`)*.

## Akun Default (Admin)

- **Email:** `admin@gmail.com`
- **Password:** `admin@123`

## Referensi

Seri tutorial **Aplikasi Perpustakaan Laravel 11** oleh *indo programmer*:
- Ep.1 Memulai Project: http://www.youtube.com/watch?v=Fo7O9UsjO5w
- Ep.2 Templating & Autentikasi: http://www.youtube.com/watch?v=iv7BC-UGo5s
- Ep.3 Kelola Data Admin: http://www.youtube.com/watch?v=5d8zsOWv2_o
- Ep.4 Kelola Data Member: http://www.youtube.com/watch?v=zl8rLDPZVo0
- Ep.5 Kelola Kategori & Buku: http://www.youtube.com/watch?v=uwFXTz0MZjg
- Ep.6 Kelola Pinjam Buku: http://www.youtube.com/watch?v=A69rIBV-6dI
- Ep.7 Pengembalian & Dashboard: http://www.youtube.com/watch?v=G5nNFfNbGyg
