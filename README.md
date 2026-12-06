
# Praktikum 10 - Aplikasi Modular PHP

## Deskripsi
Project ini merupakan implementasi konsep Object-Oriented Programming (OOP) dan framework modular menggunakan PHP dan MySQL.

Aplikasi dikembangkan dari project CRUD sebelumnya dengan menerapkan class library, pemisahan modul, template bersama, serta routing menggunakan front controller.

## Tujuan Praktikum
1. Menerapkan konsep OOP dalam aplikasi PHP.
2. Menggunakan class `Form` untuk membangun form tambah dan ubah data.
3. Menggunakan class `Database` untuk koneksi dan operasi database.
4. Mengelompokkan halaman aplikasi ke dalam direktori module.
5. Menggunakan template header, sidebar, dan footer secara bersama.
6. Menerapkan front controller dan routing whitelist.
7. Menggunakan `.htaccess` untuk URL rewriting.

## Teknologi yang Digunakan
- PHP
- MySQL
- HTML
- Apache
- XAMPP

## Struktur Direktori

```text
lab10_php_oop/
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   │
│   └── barang/
│       ├── index.php
│       ├── tambah.php
│       ├── ubah.php
│       └── hapus.php
│
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
│
├── gambar/
│
├── config.php
├── index.php
├── .htaccess
└── README.md
```

## Penjelasan Komponen

### 1. Class Library

**Form.php**

Digunakan untuk membuat form secara dinamis. Class ini mendukung beberapa jenis input, seperti text, textarea, select, radio, checkbox, password, date, dan file.

**Database.php**

Digunakan untuk mengelola koneksi database dan operasi CRUD, meliputi:
- `getAllBarang()` untuk menampilkan seluruh data barang.
- `getBarangById()` untuk mengambil data barang berdasarkan ID.
- `insertBarang()` untuk menambahkan data barang.
- `updateBarang()` untuk mengubah data barang.
- `deleteBarang()` untuk menghapus data barang.
- `close()` untuk menutup koneksi database.

### 2. Konfigurasi Database

File `config.php` digunakan untuk menyimpan konfigurasi koneksi database agar pengaturan koneksi terpisah dari halaman aplikasi.

### 3. Module

Direktori `module/` digunakan untuk mengelompokkan halaman berdasarkan fungsi aplikasi.

**Module Artikel**
- `index.php` menampilkan daftar artikel.
- `tambah.php` digunakan untuk menambahkan artikel.
- `ubah.php` digunakan untuk mengubah artikel.

**Module Barang**
- `index.php` menampilkan daftar barang.
- `tambah.php` digunakan untuk menambahkan barang.
- `ubah.php` digunakan untuk mengubah data barang.
- `hapus.php` digunakan untuk menghapus barang.

### 4. Template

Direktori `template/` berisi komponen tampilan yang digunakan bersama oleh halaman aplikasi.

- `header.php` menampilkan bagian atas aplikasi dan memanggil sidebar.
- `sidebar.php` menyediakan navigasi antarhalaman.
- `footer.php` menampilkan bagian bawah aplikasi.

### 5. Front Controller

File `index.php` utama berfungsi sebagai pusat pengendali aplikasi.

File ini memanggil class library, membaca URL, menentukan module dan halaman, kemudian memeriksa URL melalui routing whitelist sebelum menjalankan halaman yang sesuai.

Jika URL tidak terdaftar, aplikasi menampilkan pesan:

`404 - Modul atau halaman tidak ditemukan`

### 6. URL Rewriting

File `.htaccess` digunakan untuk mengarahkan permintaan URL ke `index.php`, sehingga halaman dapat diakses tanpa menuliskan nama file `index.php` secara langsung.

## Fitur Aplikasi

### Modul Artikel
- Menampilkan daftar artikel.
- Menambahkan artikel.
- Mengubah artikel.

### Modul Data Barang
- Menampilkan data barang.
- Menambahkan data barang.
- Mengunggah gambar barang.
- Mengubah data barang.
- Memperbarui gambar barang.
- Menghapus data barang.

## Cara Menjalankan Aplikasi

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Salin folder project ke direktori `htdocs`.
3. Pastikan database sudah tersedia dan konfigurasi koneksi pada `config.php` sudah sesuai.
4. Pastikan Apache mengaktifkan `mod_rewrite` dan mengizinkan penggunaan `.htaccess`.
5. Buka browser.
6. Akses aplikasi melalui alamat:

```text
http://localhost/lab10_php_oop/
```

## Pengujian

Pengujian dilakukan untuk memastikan seluruh fungsi aplikasi berjalan sesuai instruksi praktikum.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Menampilkan daftar barang | Berhasil |
| 2 | Menambahkan data barang | Berhasil |
| 3 | Mengunggah gambar barang | Berhasil |
| 4 | Mengubah data barang | Berhasil |
| 5 | Menghapus data barang | Berhasil |
| 6 | Navigasi antarhalaman | Berhasil |
| 7 | Routing whitelist | Berhasil |
| 8 | Penanganan halaman 404 | Berhasil |
| 9 | URL tanpa index.php | Berhasil |

## Kesimpulan

Melalui praktikum ini, aplikasi CRUD sebelumnya berhasil dikembangkan dengan menerapkan konsep OOP dan struktur modular. Penggunaan class `Form` dan `Database` membantu memisahkan proses pembuatan form serta pengelolaan database.

Selain itu, penggunaan template bersama, front controller, routing whitelist, dan URL rewriting membuat struktur aplikasi menjadi lebih terorganisasi dan mudah dikembangkan.
