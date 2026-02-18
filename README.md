📄 Dokumentasi Project
Sistem CRUD Data Pasien Rumah Sakit

Link Website:
https://rs-sehat.infinityfreeapp.com/?i=1

1. Deskripsi Sistem
Website ini merupakan sistem sederhana berbasis PHP dan MySQL untuk mengelola data pasien rumah sakit. Sistem ini memiliki fitur CRUD (Create, Read, Update, Delete).
Hosting menggunakan layanan gratis dari InfinityFree.

2. Fitur Sistem
 Create
Menambahkan data pasien baru ke database.

 Read
Menampilkan seluruh data pasien dalam bentuk tabel.

 Update
Mengubah data pasien yang sudah tersimpan.

 Delete
Menghapus data pasien dari database.

3. Struktur Database
Nama Tabel: pasien

Field yang digunakan:
id (Primary Key, Auto Increment)
nama_pasien (VARCHAR)
tanggal_lahir (DATE)
jenis_kelamin (ENUM: L/P)
alamat (TEXT)
no_hp (VARCHAR)
keluhan (TEXT)

4. Teknologi yang Digunakan
PHP
MySQL
HTML
CSS
InfinityFree (Web Hosting)
phpMyAdmin (Database Management)

5. Struktur File
htdocs/
│
├── index.php
├── tambah.php
├── edit.php
├── hapus.php
├── koneksi.php
└── style.css
6. Alur Sistem

User membuka website.

Sistem menampilkan data pasien.

User dapat:

Menambah data

Mengedit data

Menghapus data

Semua perubahan langsung tersimpan di database hosting.
