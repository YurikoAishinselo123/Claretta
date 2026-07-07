# Manajemen Berita Fakultas

Aplikasi web sederhana untuk mengelola berita fakultas menggunakan PHP native dan MySQL.

## Fitur Utama
- **Sistem Otentikasi**: Login untuk dua peran: Admin dan Editor.
- **CRUD Berita**: Create, Read, Update, Delete untuk manajemen artikel berita.
- **Dashboard**: Tampilan ringkasan (Total berita dan berita terbaru).
- **Desain Modern**: Antarmuka pengguna *clean* dan responsif menggunakan CSS murni (tanpa framework).

## Cara Menjalankan Aplikasi
1. Siapkan server lokal seperti XAMPP/MAMP/LAMP.
2. Buat database `db_berita_fakultas` pada MySQL.
3. Import file `database.sql` untuk membuat struktur tabel `admin` dan `berita` beserta data awal.
4. Salin kode proyek ini ke dalam folder server lokal (`htdocs` untuk XAMPP).
5. Akses melalui browser, contoh: `http://localhost/php/claretta/index.php`.

### Kredensial Login Default
- **Admin**: `admin` / `password123`
- **Editor**: `editor` / `password123`
