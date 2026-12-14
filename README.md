# Starter_Laravel — Aplikasi Manajemen User (Laravel + Tabler UI)

Project Laravel khusus untuk **Login, Register, Logout, dan CRUD Manajemen User** menggunakan tampilan **Tabler UI** (layout horizontal).

## Cara Menjalankan di Folder Baru `Starter_Laravel`
1. Buka Terminal Laragon di `D:\laragon\www`, lalu buat project Laravel baru bernama `Starter_Laravel`:
   ```bash
   composer create-project laravel/laravel Starter_Laravel
   cd Starter_Laravel
   ```
2. Ekstrak arsip ini lalu **copy-paste** isi folder `Starter_Laravel` (`app`, `database`, `resources`, dan `routes`) ke dalam `D:\laragon\www\Starter_Laravel` (timpa file lama jika diminta).
3. Buat database kosong (misal `starter_laravel`) di phpMyAdmin/HeidiSQL, lalu atur `DB_DATABASE=starter_laravel` di file `.env`.
4. Jalankan migrasi & seeder:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` dan login memakai akun default:
   - Email: `admin@makl.co.id`
   - Password: `password`
