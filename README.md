# Blog Pribadi

Aplikasi blog pribadi berbasis Laravel. Penulis (setelah login) dapat membuat, mengedit, dan menghapus artikel miliknya sendiri beserta kategorinya. Pengunjung umum dapat membaca artikel yang sudah dipublikasikan tanpa perlu login, lengkap dengan fitur pencarian dan filter kategori.

## Fitur
- Autentikasi (register, login, logout) menggunakan Laravel Breeze
- CRUD Artikel (tambah, edit, hapus, upload thumbnail, status draft/published)
- CRUD Kategori
- Halaman publik: daftar artikel published, detail artikel, pencarian, filter kategori

## Teknologi
- Laravel 12
- MySQL
- Blade + Tailwind CSS
- Laravel Breeze

## Cara Instalasi
1. Clone repository ini
2. Install dependency: `composer install` dan `npm install`
3. Copy `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database
4. Generate key: `php artisan key:generate`
5. Jalankan migration: `php artisan migrate`
6. Jalankan seeder: `php artisan db:seed --class=DemoSeeder`
7. Buat storage link: `php artisan storage:link`
8. Jalankan `npm run build`
9. Jalankan server: `php artisan serve`

## Akun Demo
- Email: `maulida.240170143@mhs.unimal.ac.id`
- Password: (isi sesuai password kamu)

## Sumber Referensi
- Dokumentasi resmi Laravel (laravel.com/docs)
- Dokumentasi Laravel Breeze