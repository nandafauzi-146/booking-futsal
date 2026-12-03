# FutsalHub

Aplikasi booking lapangan futsal berbasis Laravel. Panduan fitur dan contoh desain ada di [README-Futsal-Booking.md](README-Futsal-Booking.md), sementara `Futsal Booking.html` menjadi referensi tampilan.

## Menjalankan aplikasi

Persyaratan: PHP 8.3+, Composer, Node.js, dan npm.

Nyalakan MySQL dari XAMPP, buka `http://localhost/phpmyadmin`, lalu buat database `futsal_booking` dengan collation `utf8mb4_unicode_ci`. Konfigurasi lokal memakai MySQL pada `127.0.0.1:3306` dan akun bawaan XAMPP `root` tanpa password; ubah nilai `DB_*` di `.env` jika instalasi Anda berbeda. phpMyAdmin adalah antarmuka untuk mengelola database MySQL, bukan database terpisah.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
php artisan migrate --seed --seeder=AdminSeeder
npm run build
php artisan serve
```

Untuk menjalankan tes, buat juga database terpisah `futsal_booking_test` melalui phpMyAdmin. Tes memakai database ini dan akan menghapus/membuat ulang tabelnya; jangan arahkan konfigurasi tes ke database aplikasi.

Buka `http://127.0.0.1:8000`.

## Akun demo

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@futsal.test` | `admin123` |
| User | `budi@mail.com` | `budi123` |

Untuk tes: `php artisan test`. Perintah pembatalan booking pending: `php artisan booking:cancel-expired --hours=24`.
