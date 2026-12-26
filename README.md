# SIGAP - Sistem Informasi dan Pelaporan Isu Kelurahan

Portal pelaporan isu fasilitas dan keamanan lingkungan kelurahan.
Final Project Pengembangan Aplikasi Web (Laravel 13), Telkom University Surabaya.

- Tujuan SDG: 11 (Kota dan Permukiman yang Berkelanjutan).

## Fitur

- Warga: registrasi, login, buat laporan dengan foto, pantau status dan tanggapan
- Pegawai: lihat semua laporan, ubah status, beri tanggapan, dashboard grafik, filter
- Admin: kelola kategori isu, RT/RW, dan akun pegawai

## Kebutuhan

PHP 8.4 atau lebih baru, Composer, Node.js, MySQL

## Cara menjalankan

1. `git clone https://github.com/diniandara59-arch/Sigap-.git` lalu `cd Sigap-`
2. `composer install` dan `npm install`
3. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`
4. Buat database kosong `db_sigap`, lalu atur `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`
5. `php artisan migrate:fresh --seed`
6. `php artisan storage:link`
7. Jalankan `npm run dev` dan `php artisan serve` di dua terminal
8. Buka http://127.0.0.1:8000

## Akun contoh (lokal)

- `admin@sigap.test`, `pegawai@sigap.test`, `warga@sigap.test`
- Password: lihat `database/seeders/DatabaseSeeder.php`

## Tes

`php artisan test`

## Anggota

- Dini Andara
- Zahrany FA
- Eko Gotama
- Made Ryan Putra Paramartha
