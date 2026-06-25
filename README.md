# Sistem Manajemen Ritel Sederhana

Proyek ini adalah aplikasi web berbasis Fullstack Laravel untuk manajemen ritel sederhana. Aplikasi ini difokuskan pada pengelolaan data kategori produk dan item barang, serta memiliki manajemen pengguna dengan tingkatan akses (Role-Based Access Control).

## Fitur Utama

- **Autentikasi**: Login menggunakan Email dan Password, serta Logout yang aman (fitur Register dan Lupa Password telah dihapus sesuai kebutuhan).
- **Manajemen Kategori**: Menambah, melihat, mengubah, dan menghapus data kategori.
- **Manajemen Item**: Menambah, melihat, mengubah, dan menghapus data item beserta stok dan harganya. Setiap item terkait dengan satu kategori.
- **Manajemen User**: Khusus untuk **Admin**, dapat melihat daftar pengguna (role user), serta melakukan manajemen (tambah, edit, hapus).
- **Role-Based Access Control (RBAC)**:
    - **Admin**: Memiliki akses penuh ke semua fitur (Dashboard, Kategori, Item, Manajemen User).
    - **User**: Hanya dapat mengakses Dashboard, Kategori, dan Item. Akses ke Manajemen User diblokir.
- **Dark Mode**: Mendukung mode gelap/terang secara manual dengan tombol floating di kanan bawah halaman.

## Stack Teknologi

- **Framework**: Laravel 13
- **Frontend**: Blade Templates, Tailwind CSS, Alpine.js
- **Authentication**: Laravel Breeze (Starter Kit)
- **Database**: MySQL / MariaDB

---

## 🚀 Panduan Instalasi & Setup (Setup Environment)

Ikuti langkah-langkah berikut untuk menjalankan proyek ini secara lokal:

1. **Clone repositori** atau ekstrak kode proyek ke dalam direktori lokal server Anda (misalnya: `htdocs` untuk XAMPP, atau `www` untuk Laragon).
2. Buka terminal/command prompt di direktori root proyek.
3. Instal semua dependensi PHP menggunakan Composer:
    ```bash
    composer install
    ```
4. Instal semua dependensi NPM (JavaScript & Tailwind):
    ```bash
    npm install
    ```
5. Salin file environment:
    ```bash
    cp .env.example .env
    ```
6. Buka file `.env` yang baru saja disalin, dan atur koneksi database Anda (sesuaikan `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dengan konfigurasi lokal Anda):
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=test
    DB_USERNAME=root
    DB_PASSWORD=
    ```
7. Generate application key Laravel:
    ```bash
    php artisan key:generate
    ```
8. Jalankan migrasi database beserta seeder (untuk membuat tabel dan akun default):
    ```bash
    php artisan migrate --seed
    ```
9. Build aset frontend:
    ```bash
    npm run build
    # atau untuk mode development: npm run dev
    ```
10. Jalankan server Laravel (jika Anda tidak menggunakan virtual host dari Laragon/XAMPP):
    ```bash
    php artisan serve
    ```
    Aplikasi dapat diakses di `http://localhost:8000`.

---

## 🔑 Informasi Login Default

Setelah Anda menjalankan perintah `php artisan migrate --seed` di atas, sistem akan otomatis membuat akun dengan role admin.

- **Email:** `admin@gmail.com`
- **Password:** `admin123`
