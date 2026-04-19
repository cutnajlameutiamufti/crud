# CRUD Kucing Sederhana (Laravel)

Proyek ini adalah aplikasi web CRUD (Create, Read, Update, Delete) sederhana untuk mengelola data kucing menggunakan Framework Laravel. Aplikasi ini dirancang dengan antarmuka (UI) HTML polos tanpa CSS untuk memudahkan pemahaman struktur dasar web dan logika pemrograman.

## Fitur Utama
- **Create**: Menambah data kucing baru (Nama, Ras, Umur, Deskripsi).
- **Read**: Menampilkan daftar kucing dalam format tabel HTML standar.
- **Update**: Mengubah informasi data kucing yang sudah ada.
- **Delete**: Menghapus data kucing dari database.

## Teknologi yang Digunakan
- **Framework**: Laravel 11.x
- **Bahasa Pemrograman**: PHP
- **Database**: MySQL
- **Antarmuka**: Plain HTML (No CSS)

## Cara Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/username/nama-repo.git
   cd nama-repo
   ```

2. **Instal Dependensi**
   Pastikan Anda sudah menginstal Composer, lalu jalankan:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env` dan atur koneksi database Anda:
   ```bash
   cp .env.example .env
   ```
   Atur bagian ini di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrasi Database**
   Pastikan MySQL sudah berjalan, lalu jalankan:
   ```bash
   php artisan migrate
   ```

6. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://localhost:8000`.

## Struktur Folder Penting untuk Dipelajari
- **Controller**: `app/Http/Controllers/CatController.php` (Logika Bisnis)
- **Model**: `app/Models/Cat.php` (Interaksi Database)
- **Migration**: `database/migrations/xxxx_create_cats_table.php` (Struktur Tabel)
- **Views**: `resources/views/cats/` (Tampilan HTML)
- **Routes**: `routes/web.php` (Pengaturan URL)

---
*Proyek ini dibuat untuk tujuan pembelajaran dan pengujian dasar CRUD.*
