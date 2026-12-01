# Laporan Praktikum 9

- **NAMA**        : FAHREZA BINTANG MAHESA
- **NIM**         : 312110220
- **KELAS**       : I253A
- **MATA KULIAH** : PEMROGRAMAN WEB


## 1. Cara Menjalankan
1. Ekstrak folder `Lab9Web_Integrasi_Latihan1` ke `C:\\xampp\\htdocs\\`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Pastikan database `latihan_1` sudah ada di phpMyAdmin.
4. Pastikan tabel `data_barang` memiliki kolom `id_barang`, `kategori`, `nama`, `gambar`, `harga_beli`, `harga_jual`, dan `stok`.
5. Buka `config/database.php`. Default-nya memakai host `localhost`, user `root`, password kosong, dan database `latihan 1`. Sesuaikan hanya jika konfigurasi MySQL Anda berbeda.
6. Buka `http://localhost/Lab9Web_Integrasi_Latihan1/`.
7. Jika Apache menggunakan port 8080, buka `http://localhost:8080/Lab9Web_Integrasi_Latihan1/`.

## 2. Struktur Direktori
```text
Lab9Web_Integrasi_Latihan1/
├── index.php
├── config/
│   └── database.php
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── dashboard.php
│   ├── home.php
│   ├── profil.php
│   ├── kontak.php
│   ├── demo-function.php
│   └── 404.php
├── helpers/
│   └── functions.php
├── modules/
│   ├── user/
│   │   ├── list.php
│   │   ├── add.php
│   │   ├── edit.php
│   │   └── delete.php
│   └── auth/
│       ├── login.php
│       └── logout.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── gambar
└── database
```

## 3. Langkah Praktikum
1. Membuat file `pesan.php` dan menguji `include`.
2. Menguji `require` saat file tersedia dan saat file tidak ditemukan.
3. Menguji `include_once` dan `require_once`.
4. Membuat template bersama pada `views/header.php` dan `views/footer.php`.
5. Membuat beberapa halaman dengan konten berbeda yang menggunakan template sama.
6. Membuat function di `helpers/functions.php`, termasuk tiga latihan utama: `konversiCelciusKeFahrenheit()`, `tentukanStatusNilai()`, dan `hitungTotal()`.
7. Menyusun direktori sesuai pemisahan tanggung jawab.
8. Membuat routing pada `index.php` dengan whitelist dan halaman 404.
9. Memindahkan CRUD Data Barang Praktikum 8 ke `modules/user/` dan menggunakan koneksi `latihan1`.
10. Menguji proses tambah, tampil, ubah, dan hapus data.

## 4. Pengujian CRUD
- **Create:** tambah barang, boleh tanpa gambar atau dengan gambar.
- **Read:** pastikan data dari tabel `data_barang` tampil.
- **Update:** ubah nama, kategori, harga, stok, dan opsional gambar.
- **Delete:** hapus data melalui tombol Hapus.

## 5. Screenshot 
**a) Struktur Direktori**


![imge alt](https://github.com/fahrezabm2801-coder/Lab9Web./blob/25b4f9263c2c1ad31133f03e37deaca3bde707cf/struktur%20direktori_lab9.png)



**b) Template**
![imge alt](https://github.com/fahrezabm2801-coder/Lab9Web./blob/25b4f9263c2c1ad31133f03e37deaca3bde707cf/tamplate_lab9.png) 
**c) Function**
![imge alt](https://github.com/fahrezabm2801-coder/Lab9Web./blob/25b4f9263c2c1ad31133f03e37deaca3bde707cf/function_lab9.png) 
![imge alt](https://github.com/fahrezabm2801-coder/Lab9Web./blob/25b4f9263c2c1ad31133f03e37deaca3bde707cf/function%20code_lab9.png) 
**d) Routing Gagal Dan Berhasil**
![imge alt](https://github.com/fahrezabm2801-coder/Lab9Web./blob/25b4f9263c2c1ad31133f03e37deaca3bde707cf/roating%20gagal_lab9.png) 
![imge alt](https://github.com/fahrezabm2801-coder/Lab9Web./blob/25b4f9263c2c1ad31133f03e37deaca3bde707cf/roating%20berhasil_lab9.png) 
**e) CRUD**
![imge alt](https://github.com/fahrezabm2801-coder/Lab9Web./blob/25b4f9263c2c1ad31133f03e37deaca3bde707cf/Data%20barang_lab9.png) 
![imge alt](https://github.com/fahrezabm2801-coder/Lab9Web./blob/25b4f9263c2c1ad31133f03e37deaca3bde707cf/tambah%20barang_lab9.png) 
![imge alt](https://github.com/fahrezabm2801-coder/Lab9Web./blob/25b4f9263c2c1ad31133f03e37deaca3bde707cf/ubah%20barang_lab9.png) 

## 6. Tujuan Project
Project ini menerapkan materi Praktikum 9 (PHP Modular) dengan melanjutkan aplikasi CRUD Data Barang dari Praktikum yang sebelumnya.
