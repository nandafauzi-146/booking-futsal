# FutsalHub

Aplikasi booking lapangan futsal berbasis Laravel.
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


## ADMIN
Untuk tes: `php artisan test`. Perintah pembatalan booking pending: `php artisan booking:cancel-expired --hours=24`.

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-03 pukul 14 41 20" src="https://github.com/user-attachments/assets/24080f69-93b4-4e96-a23b-82ab730bf18e" />

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-03 pukul 14 41 34" src="https://github.com/user-attachments/assets/80211ba9-1eff-4bdc-ad25-c7d68f0fdb94" />

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-03 pukul 14 42 16" src="https://github.com/user-attachments/assets/f262be5e-98ad-4e3d-832e-b5af1a07ca63" />

<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-03 pukul 14 42 40" src="https://github.com/user-attachments/assets/3b20ac08-bf37-471f-9ccd-83a4bf42da46" />


## USER 


![Uploading Tangkapan Layar 2026-12-03 pukul 14.44.29.png…]()


<img width="1680" height="1050" alt="Tangkapan Layar 2026-12-03 pukul 14 44 44" src="https://github.com/user-attachments/assets/e6acb44e-9101-496f-b8a5-9af6c1127510" />


