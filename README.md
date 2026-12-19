
# Praktikum 12 - Integrasi API dan Web Dinamis

## Deskripsi Project

Project ini merupakan pengembangan aplikasi modular PHP dari Praktikum 10 dan Praktikum 11. Pada Praktikum 12, aplikasi dikembangkan dengan mengintegrasikan REST API, JSON, dan Fetch API untuk melakukan pertukaran data antara frontend dan backend tanpa perlu memuat ulang seluruh halaman.

Pengembangan dilakukan pada fitur Data Barang dengan menggunakan database dari project sebelumnya.

## Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Fetch API
- JSON
- XAMPP
- Visual Studio Code

## Fitur Aplikasi

1. Menampilkan data barang menggunakan API GET.
2. Menambahkan data barang menggunakan POST tanpa reload halaman.
3. Memperbarui seluruh data menggunakan PUT.
4. Memperbarui sebagian data menggunakan PATCH.
5. Menghapus data barang menggunakan DELETE.
6. Menampilkan loading, empty state, dan error state.
7. Validasi input pada server.
8. Autentikasi pengguna menggunakan session.
9. Perlindungan CSRF token.
10. Menggunakan prepared statement untuk query database.

## Struktur Project

```text
lab10_php_oop/
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── Auth.php
├── module/
│   ├── artikel/
│   ├── barang/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   ├── hapus.php
│   │   ├── api.php
│   │   └── fetch.php
│   ├── auth/
│   └── dashboard/
├── template/
│   ├── assets/
│   │   └── style.css
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── gambar/
├── config.php
├── index.php
└── .htaccess
```

## Dokumentasi API

Endpoint API Data Barang:

```text
http://localhost/lab10_php_oop/barang/api
```

| Method | Fungsi |
|---|---|
| GET | Mengambil seluruh data barang |
| POST | Menambahkan data barang |
| PUT | Memperbarui seluruh data barang |
| PATCH | Memperbarui sebagian data barang |
| DELETE | Menghapus data barang |

### 1. GET

Digunakan untuk mengambil data barang dari database dan mengembalikannya dalam format JSON.

### 2. POST

Digunakan untuk menambahkan data barang baru melalui Fetch API tanpa memuat ulang halaman.

### 3. PUT

Digunakan untuk memperbarui seluruh informasi barang berdasarkan ID.

### 4. PATCH

Digunakan untuk memperbarui sebagian informasi barang berdasarkan ID.

### 5. DELETE

Digunakan untuk menghapus data barang berdasarkan ID.

## Keamanan API

Beberapa penerapan keamanan pada project ini:

- Validasi input dilakukan pada server.
- Query database menggunakan prepared statement.
- Penggunaan HTTP status code sesuai kondisi request.
- Respons API menggunakan format JSON.
- Endpoint perubahan data dibatasi untuk pengguna yang sudah login.
- Perlindungan CSRF diterapkan pada request berbasis session.
- Detail kesalahan database tidak ditampilkan kepada pengguna.
- Data sensitif seperti password hash tidak dikirimkan melalui respons API.

## Cara Menjalankan Project

1. Pastikan Apache dan MySQL pada XAMPP sudah aktif.
2. Letakkan folder project di dalam direktori `htdocs`.
3. Buat atau impor database melalui phpMyAdmin.
4. Sesuaikan konfigurasi database pada file `config.php`.
5. Jalankan aplikasi melalui browser:

```text
http://localhost/lab10_php_oop/
```

6. Login menggunakan akun yang sudah terdaftar.
7. Buka menu Data Barang untuk mengakses fitur CRUD dan integrasi API.

## Pengujian

Pengujian dilakukan menggunakan browser dan Chrome DevTools.

Beberapa pengujian yang dilakukan:

- GET untuk mengambil data barang.
- POST untuk menambahkan data barang.
- PUT untuk memperbarui seluruh data.
- PATCH untuk memperbarui sebagian data.
- DELETE untuk menghapus data.
- Pengujian validasi input.
- Pengujian autentikasi dan CSRF.
- Pemeriksaan request dan response melalui Network Tab.
- Pemeriksaan data yang tersimpan pada database.

## Kendala dan Penyelesaian

Salah satu kendala yang ditemukan selama pengerjaan adalah file CSS tidak tampil pada halaman aplikasi karena alamat pemanggilan file belum sesuai dengan lokasi penyimpanannya.

Permasalahan diselesaikan dengan menyesuaikan alamat CSS menjadi:

```html
<link rel="stylesheet" href="/lab10_php_oop/template/assets/style.css">
```

Setelah path diperbaiki, CSS berhasil diterapkan pada halaman aplikasi.

## Kesimpulan

Melalui Praktikum 12, aplikasi modular PHP dikembangkan dengan mengintegrasikan REST API, JSON, dan Fetch API. Pengembangan ini memungkinkan proses pengambilan, penambahan, pembaruan, dan penghapusan data dilakukan secara asynchronous tanpa harus memuat ulang seluruh halaman.

Selain itu, penerapan validasi server, prepared statement, autentikasi, dan perlindungan CSRF membantu meningkatkan keamanan aplikasi.
