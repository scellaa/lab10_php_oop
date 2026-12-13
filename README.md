# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Lanjutan dari Praktikum 10 (PHP OOP dan Framework Modular).
Fitur registrasi, login, logout, session, dan pembatasan hak akses
ditambahkan ke project `lab10_php_oop` yang sudah ada.

## Fitur

- Registrasi pengguna dengan password di-hash (`password_hash()`)
- Login dengan `password_verify()` dan `session_regenerate_id(true)`
- Logout (menghapus data session dan cookie session)
- Route terproteksi (wajib login) lewat router
- Pembatasan role (admin) di sisi server
- Halaman dashboard dan profil
- Menu sidebar berubah sesuai status login

## Struktur Direktori

```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php            [BARU]
├── module/
│   ├── artikel/
│   ├── barang/
│   ├── auth/               [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   └── dashboard/          [BARU]
│       ├── index.php
│       ├── profil.php
│       └── kelola.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Konfigurasi Database

1. Jalankan Apache dan MySQL di XAMPP.
2. Buat atau gunakan database `latihan1` melalui phpMyAdmin.
3. Sesuaikan `config.php` bila perlu:

```php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan1"
];
```

## Skema Tabel `users`

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'user'
);
```

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PRIMARY KEY, AUTO_INCREMENT | ID pengguna |
| nama | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(100), UNIQUE | Email untuk login |
| password_hash | VARCHAR(255) | Hasil `password_hash()`, bukan password asli |
| role | VARCHAR(20), default `user` | Hak akses (`user` atau `admin`) |

## Daftar Route

URL dasar: `http://localhost/lab10_php_oop/`

| Route | File | Akses |
|---|---|---|
| `artikel/index` | module/artikel/index.php | Publik |
| `artikel/tambah` | module/artikel/tambah.php | Login |
| `artikel/ubah` | module/artikel/ubah.php | Login |
| `barang/index` | module/barang/index.php | Publik |
| `barang/tambah` | module/barang/tambah.php | Login |
| `barang/ubah` | module/barang/ubah.php | Login |
| `barang/hapus` | module/barang/hapus.php | Login |
| `auth/register` | module/auth/register.php | Publik |
| `auth/login` | module/auth/login.php | Publik |
| `auth/logout` | module/auth/logout.php | Publik |
| `dashboard/index` | module/dashboard/index.php | Login |
| `dashboard/profil` | module/dashboard/profil.php | Login |
| `admin/kelola` | module/dashboard/kelola.php | Login + role `admin` |

Route yang tidak terdaftar menampilkan 404. Router memakai whitelist.

## Akun Uji

Password tidak dicantumkan di repository. Buat akun lewat halaman registrasi.

| Email | Role | Cara membuat |
|---|---|---|
| user@example.com | user | Daftar lewat `auth/register` |
| admin@example.com | admin | Daftar lewat `auth/register`, lalu ubah role lewat SQL di bawah |

```sql
UPDATE users SET role = 'admin'
WHERE email = 'admin@example.com';
```

Setelah role diubah, logout lalu login lagi agar session membaca role terbaru.
Form registrasi publik tidak menyediakan pilihan role; role dikunci `user`
di method `registerUser()`.

## Langkah Menjalankan Aplikasi

1. Salin folder project ke `C:\xampp\htdocs\lab10_php_oop`.
2. Jalankan Apache dan MySQL pada XAMPP Control Panel.
3. Buat tabel `users` dengan SQL pada bagian Skema Tabel.
4. Pastikan `mod_rewrite` aktif dan `RewriteBase` di `.htaccess` bernilai `/lab10_php_oop/`.
5. Buka `http://localhost/lab10_php_oop/auth/register` untuk mendaftar.
6. Login di `http://localhost/lab10_php_oop/auth/login`.

## Pengujian

| No | Skenario | Hasil |
|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil |
| 2 | Data kosong/email tidak valid | Ditolak validasi server |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar." |
| 5 | Registrasi valid | Data tersimpan, password berupa hash |
| 6 | Login password salah | Ditolak dengan pesan umum |
| 7 | Login benar | Session dibuat, dashboard terbuka |
| 8 | Akses dashboard tanpa login | Dialihkan ke login |
| 9 | Refresh dashboard | Status login tetap aktif |
| 10 | Logout lalu akses dashboard | Session berakhir, akses ditolak |
| 11 | Akses route tak terdaftar | 404 |
| 12 | Role `user` membuka route admin | 403 |

## Kendala dan Solusi

1. **`Failed opening required class/Auth.php`.**
   File `auth.php` tersimpan di root project, bukan di folder `class/`.
   Solusi: file dipindah ke `class/` dan namanya diubah menjadi `Auth.php`.
2. **`Call to undefined method Database::findUserByEmail()`.**
   Dua method baru belum ditambahkan ke class `Database`.
   Solusi: method `findUserByEmail()` dan `registerUser()` ditambahkan.
3. **`Table 'latihan1.users' doesn't exist`.**
   Tabel `users` belum dibuat di database.
   Solusi: tabel dibuat dengan SQL pada bagian Skema Tabel.
4. **`Parse error: Unclosed '{'` pada `Database.php`.**
   Kurung kurawal penutup class terhapus saat menempel kode.
   Solusi: kurung penutup class dikembalikan di akhir file.

## Catatan Keamanan

- Password disimpan sebagai hash, tidak pernah sebagai teks biasa.
- Query memakai prepared statement.
- Output pengguna dilindungi `htmlspecialchars()`.
- Pesan login gagal bersifat umum.
- Pemeriksaan akses dilakukan di sisi server (router dan `Auth`).
- Logout lewat link biasa hanya untuk latihan; di produksi sebaiknya POST dengan token CSRF.