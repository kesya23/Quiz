# Quiz PBWL - Sistem Informasi Jasa Pengeringan Gabah (Laravel 13)

Struktur project sama dengan Project 8 (Laravel + Fortify + Bootstrap), disesuaikan
dengan soal quiz: database `tb_pelanggan`, `tb_layanan`, `tb_transaksi`, `tb_users`.

## Soal 1 - Database
File query: `database/sql/quiz_pengeringan_gabah.sql`
Buka di Visual Studio Code, lalu jalankan di phpMyAdmin (tab SQL / Import).
File ini membuat database `db_pengeringan_gabah`, 4 tabel + foreign key, dan data contoh.

## Soal 2 - Menjalankan aplikasi
1. Pastikan PHP >= 8.3 dan Composer terpasang (XAMPP/Laragon terbaru).
2. `composer install` (atau `composer update` jika diminta) di folder project.
3. Pastikan `.env` -> `DB_DATABASE=db_pengeringan_gabah`.
4. `php artisan migrate --seed`
   (tabel tb_* yang sudah dibuat dari file SQL akan dilewati otomatis;
   migrate tetap perlu untuk tabel `sessions`, `cache`, `jobs`).
5. Buka `http://localhost/pengeringan-gabah/public` atau jalankan `php artisan serve`.

## Akun login
- Username: `admin`
- Password: `admin`

## Fitur
- Login (Laravel Fortify) memakai `tb_users` (`user_name`, `user_password`, `user_aktif`)
- CRUD Transaksi (`tb_transaksi`) - total otomatis = harga layanan x berat gabah (kg)
- CRUD Pelanggan, CRUD Layanan, CRUD Pengguna
- Semua halaman selain beranda & login dilindungi middleware `auth`

## Catatan
- `trans_berat` pada ERD dipakai sebagai **berat gabah (kg)**.
- `trans_tgl_masuk` = tanggal gabah masuk, `trans_tgl_selesai` = tanggal pengeringan selesai.
