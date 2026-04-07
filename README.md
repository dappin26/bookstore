# 📚 Toko Buku - Aplikasi Web Sederhana

Aplikasi web toko buku dengan sistem autentikasi berbasis role (Admin & Pelanggan) menggunakan Laravel 11.

## ✨ Fitur Utama

-   🏠 **Landing Page**: Halaman beranda yang menarik
-   📝 **Register**: Pendaftaran dengan pilihan role
-   🔐 **Login**: Autentikasi pengguna
-   👨‍💼 **Dashboard Admin**: Panel untuk mengelola toko
-   👤 **Dashboard Pelanggan**: Panel untuk berbelanja

## 🚀 Quick Start

### 1. Jalankan XAMPP

-   Start Apache & MySQL

### 2. Jalankan Migration

```bash
php artisan migrate
```

### 3. Jalankan Server

```bash
php artisan serve
```

### 4. Akses Aplikasi

-   **Landing Page**: http://localhost:8000
-   **Login**: http://localhost:8000/login
-   **Register**: http://localhost:8000/register

## 👥 Akun Testing

**Admin:**

-   Email: `admin1@tokobuku.com`
-   Password: `password`

**Pelanggan:**

-   Email: `pelanggan1@gmail.com`
-   Password: `password`

## 📖 Dokumentasi Lengkap

Lihat [DOKUMENTASI.md](DOKUMENTASI.md) untuk panduan lengkap.

## 🛠️ Teknologi

-   Laravel 11
-   PHP 8.2
-   MySQL/MariaDB
-   Blade Templates

## 📝 Database

Database: `toko_buku`

Tabel `pengguna`:

-   id_pengguna (PK)
-   nama
-   email (unique)
-   password
-   role (admin/pelanggan)

## 📄 Lisensi

Project untuk keperluan pembelajaran.

---

Made with ❤️ using Laravel
