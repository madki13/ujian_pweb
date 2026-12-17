# 📚 Aplikasi Manajemen Perpustakaan

Aplikasi web manajemen perpustakaan berbasis **Laravel 11** dan **Livewire 3** untuk mengelola data admin, anggota (member), kategori, katalog buku, peminjaman, hingga pengembalian buku beserta perhitungan denda otomatis.

## ✨ Fitur Utama

- **Dashboard Ringkasan**  
  Menampilkan jumlah total anggota (`member`), buku, peminjaman aktif, dan riwayat pengembalian secara *real-time*.
- **Autentikasi Admin**  
  Sistem login dan logout menggunakan autentikasi Laravel dengan proteksi *middleware* `auth` pada seluruh halaman pengelolaan, serta dukungan *seeder* akun admin default.
- **Kelola Data Admin / Staff**  
  CRUD data pengelola aplikasi (`jenis: admin`) lengkap dengan validasi form, *pagination*, pencarian *real-time* berdasarkan nama/email, pembaruan kata sandi opsional, dan *soft delete*.
- **Kelola Data Member**  
  CRUD data anggota perpustakaan (`jenis: member`) mencakup nama lengkap, alamat, nomor telepon, dan email tanpa memerlukan kata sandi.
- **Kelola Data Kategori & Buku**  
  Manajemen kategori buku (nama dan deskripsi) serta katalog buku (judul, kategori, penulis, penerbit, ISBN, tahun terbit, dan jumlah stok) menggunakan relasi *one-to-many* (`belongsTo`).
- **Manajemen Peminjaman Buku**  
  Pencatatan transaksi peminjaman buku oleh anggota dengan penentuan tanggal pengembalian otomatis **7 hari** sejak tanggal pinjam dan status transaksi (`pinjam` / `kembali`).
- **Pengembalian Buku & Denda Otomatis**  
  Memproses pengembalian buku yang sedang dipinjam, menghitung selisih hari keterlambatan secara otomatis, menetapkan denda **Rp1.000/hari** jika terlambat, memperbarui status pinjaman menjadi `kembali`, serta menampilkan riwayat pengembalian.

## 🛠️ Teknologi yang Digunakan

- **Framework Backend:** Laravel 11
- **Full-stack Interaktif:** Livewire 3 (dengan *layout templating* & modal)
- **Antarmuka (UI):** Bootstrap 4.5
- **Database:** SQLite (default Laravel 11, kompatibel dengan MySQL/MariaDB)
- **Environment Pengembangan:** Laravel Herd / Composer & PHP 8.3

## 🗄️ Struktur Entitas Database

Proyek ini terdiri dari 5 tabel utama dengan dukungan **Soft Deletes**:

1. `users` — Menyimpan data admin dan member (`nama`, `alamat`, `telepon`, `email`, `password` *nullable*, `jenis`: `admin` | `member`).
2. `kategoris` — Menyimpan kategori buku (`nama`, `deskripsi`).
3. `bukus` — Menyimpan data buku (`kategori_id`, `judul`, `penulis`, `penerbit`, `isbn`, `tahun`, `jumlah`).
4. `pinjams` — Menyimpan transaksi peminjaman (`user_id`, `buku_id`, `tgl_pinjam`, `tgl_kembali`, `status`: `pinjam` | `kembali`).
5. `pengembalians` — Menyimpan transaksi & riwayat pengembalian (`pinjam_id`, `tgl_kembali`, `denda`).

## 🚀 Instalasi Singkat

1. **Clone repositori**
   ```bash
   git clone <url-repositori-anda>
   cd <nama-folder-proyek>
