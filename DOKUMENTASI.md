# Toko Buku - Landing Page dengan Login & Register

Aplikasi web sederhana untuk toko buku dengan sistem autentikasi berbasis role (Admin & Pelanggan).

## Fitur

-   **Landing Page**: Halaman beranda yang menarik dengan informasi toko buku
-   **Register**: Pendaftaran akun baru dengan pilihan role (Admin/Pelanggan)
-   **Login**: Halaman login untuk masuk ke sistem
-   **Dashboard Admin**: Panel khusus untuk administrator mengelola toko
-   **Dashboard Pelanggan**: Panel untuk pelanggan melihat dan membeli buku
-   **Role-based Access**: Setiap role memiliki akses yang berbeda

## Teknologi

-   Laravel 11
-   PHP 8.2
-   MySQL (MariaDB)
-   Blade Templates
-   Custom CSS

## Struktur Database

Tabel `pengguna`:

-   `id_pengguna` (Primary Key, Auto Increment)
-   `nama` (VARCHAR 100)
-   `email` (VARCHAR 100, Unique)
-   `password` (VARCHAR 250)
-   `role` (ENUM: 'admin', 'pelanggan')
-   `created_at`, `updated_at` (Timestamps)

## Cara Menjalankan

### 1. Pastikan XAMPP sudah running

-   Jalankan Apache
-   Jalankan MySQL

### 2. Konfigurasi Database

File `.env` sudah dikonfigurasi dengan:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_buku
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Jalankan Migration (Jika belum)

```bash
php artisan migrate
```

### 4. Jalankan Server

```bash
php artisan serve
```

### 5. Akses Aplikasi

Buka browser dan akses:

-   **Landing Page**: http://localhost:8000
-   **Login**: http://localhost:8000/login
-   **Register**: http://localhost:8000/register

## User Testing

Jika tabel pengguna sudah berisi data, Anda bisa login dengan:

**Admin:**

-   Email: admin1@tokobuku.com
-   Password: password

**Pelanggan:**

-   Email: pelanggan1@gmail.com
-   Password: password

## Alur Penggunaan

1. **Register**:

    - Klik tombol "Register" di landing page atau login page
    - Isi form: Nama, Email, Password, dan pilih Role
    - Setelah register, otomatis login dan diarahkan ke dashboard sesuai role

2. **Login**:

    - Masukkan email dan password
    - Sistem akan mengarahkan ke dashboard sesuai role:
        - Admin → `/admin/dashboard`
        - Pelanggan → `/pelanggan/dashboard`

3. **Dashboard**:

    - **Admin**: Dapat mengelola buku, pelanggan, pesanan, dan melihat laporan
    - **Pelanggan**: Dapat menjelajahi buku, menambah ke keranjang, dan melihat pesanan

4. **Logout**:
    - Klik tombol "Logout" di navbar dashboard
    - Akan diarahkan kembali ke landing page

## Keamanan

-   Password disimpan dalam plain text (untuk development)
    -   **Catatan**: Untuk production, sebaiknya gunakan Hash
-   Middleware `auth:pengguna` melindungi routes dashboard
-   Middleware `role` memastikan user hanya mengakses dashboard sesuai rolenya
-   Session-based authentication

## Struktur File

```
app/
  Http/
    Controllers/
      AuthController.php      # Handle login, register, logout
      DashboardController.php # Handle dashboard views
    Middleware/
      CheckRole.php           # Middleware untuk validasi role
  Models/
    Pengguna.php             # Model untuk tabel pengguna

resources/
  views/
    welcome.blade.php        # Landing page
    auth/
      login.blade.php        # Halaman login
      register.blade.php     # Halaman register
    dashboard/
      admin.blade.php        # Dashboard admin
      pelanggan.blade.php    # Dashboard pelanggan

routes/
  web.php                    # Route definitions

config/
  auth.php                   # Konfigurasi authentication guard

database/
  migrations/
    xxxx_create_pengguna_table.php  # Migration tabel pengguna
```

## Customisasi

### Mengubah Warna Tema

Edit bagian gradient di masing-masing view file:

```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

### Menambah Fitur Baru

1. Buat controller baru: `php artisan make:controller NamaController`
2. Tambahkan routes di `routes/web.php`
3. Buat view di `resources/views/`

## Troubleshooting

**Error: Table 'pengguna' already exists**

-   Tabel sudah ada di database, skip migration atau drop tabel terlebih dahulu

**Error: 403 Forbidden**

-   Pastikan Anda login dengan role yang sesuai
-   Admin hanya bisa akses `/admin/dashboard`
-   Pelanggan hanya bisa akses `/pelanggan/dashboard`

**Session tidak berfungsi**

-   Pastikan `SESSION_DRIVER=database` di `.env`
-   Jalankan migration untuk tabel sessions

## Pengembangan Selanjutnya

-   [ ] Implementasi CRUD untuk buku
-   [ ] Sistem keranjang belanja
-   [ ] Proses checkout dan pembayaran
-   [ ] Upload foto buku
-   [ ] Filter dan search buku
-   [ ] Review dan rating buku
-   [ ] Laporan penjualan untuk admin
-   [ ] Implementasi password hashing dengan bcrypt
-   [ ] Email verification
-   [ ] Forgot password functionality

## Lisensi

Project ini dibuat untuk keperluan pembelajaran.

---

Dibuat dengan ❤️ menggunakan Laravel
