# SiPustaka — Laravel + React + Inertia (HMVC)

## Persiapan

1. Buat MySQL database `db_sipustaka` (atau jalankan di MySQL: `CREATE DATABASE db_sipustaka CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`).
2. Jalankan `composer install`, `npm install`, dan `php artisan key:generate`.
3. Periksa `.env` menggunakan MySQL `127.0.0.1:3306`, database `db_sipustaka`, user `root`.
4. Jalankan `php artisan migrate --seed` dan `php artisan storage:link`.
5. Jalankan `npm run dev` serta `php artisan serve`.

Akun demo seeder: `admin@sipustaka.test` dan `user@sipustaka.test`, kata sandi keduanya `password`. Ganti kata sandi demo sebelum penggunaan bersama.

Fitur autentikasi disediakan Fortify. Modul ada di `app/Modules/{Books,Loans,UserManagement}`; routes, requests, controllers, model, migration, dan halaman Inertia berada di masing-masing modul. `composer.json` memakai Composer Merge Plugin untuk metadata modul. Halaman React modul ditemukan dari `resources/js/app.tsx`, dan pemindaian Tailwind memasukkan TSX modul dari `resources/css/app.css`.
