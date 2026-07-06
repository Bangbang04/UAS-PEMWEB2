# 🎮 Toko Game

## Deskripsi Aplikasi

Toko Game merupakan aplikasi berbasis web yang dibuat menggunakan PHP Native, MySQL, Bootstrap, HTML, CSS, dan JavaScript. Aplikasi ini digunakan untuk menjual game secara online. Pengguna dapat melakukan registrasi, login, memilih game, memasukkan game ke keranjang, melakukan checkout, mengunggah bukti pembayaran, serta melihat riwayat transaksi.

Pada sisi administrator tersedia fitur login admin, dashboard, manajemen kategori, manajemen game, melihat transaksi, dan melakukan verifikasi pembayaran pengguna.

---

# Teknologi yang Digunakan

- PHP Native
- MySQL
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- XAMPP

---

# Fitur Aplikasi

## User

- Register
- Login
- Melihat daftar game
- Keranjang Belanja
- Checkout
- Upload Bukti Pembayaran
- Riwayat Pembelian
- Logout

## Admin

- Login Admin
- Dashboard
- CRUD Kategori
- CRUD Game
- Melihat Transaksi
- Verifikasi Pembayaran
- Logout

---
## Hasil pengujian
<img width="1890" height="902" alt="login untuk pengunjung" src="https://github.com/user-attachments/assets/b4d9e94b-3514-43c1-bb98-6c53b836c626" />
<img width="1882" height="952" alt="login user" src="https://github.com/user-attachments/assets/a8f3ef86-8cb4-400c-b042-979ea79c9787" />
<img width="1805" height="882" alt="login admin" src="https://github.com/user-attachments/assets/7de19093-03e9-40ad-b911-80182320519a" />
<img width="1905" height="931" alt="register admin" src="https://github.com/user-attachments/assets/6d41b980-e506-40b0-b132-f2ec84af3bdd" />
<img width="1901" height="921" alt="home user" src="https://github.com/user-attachments/assets/1501309a-6657-4728-b52a-9daa7c11df43" />
<img width="1911" height="965" alt="keranjang" src="https://github.com/user-attachments/assets/66acf7ab-329e-4e9f-a860-3382cbdc4666" />
<img width="1306" height="647" alt="checkout user" src="https://github.com/user-attachments/assets/fc2bc993-a56c-4a5c-9605-b902ef174afe" />
<img width="1830" height="797" alt="upload setelah checkout" src="https://github.com/user-attachments/assets/56e8dd1a-123d-4cc0-991b-5cbce2edaead" />
<img width="1292" height="262" alt="setelah di konfir" src="https://github.com/user-attachments/assets/56e339b2-db90-434b-8fee-3bbc3c1711b6" />
<img width="1917" height="591" alt="riwayat setelah pembelian" src="https://github.com/user-attachments/assets/3b38c867-5c24-40c5-9814-3effe88a59d8" />
<img width="1906" height="871" alt="dashbord admin" src="https://github.com/user-attachments/assets/9fce0dee-9e0c-44f6-9ca2-004cb9a70604" />
<img width="1736" height="657" alt="edit kategori" src="https://github.com/user-attachments/assets/edd0ae17-d0f5-402f-8ec3-b9dffb764405" />
<img width="1736" height="657" alt="edit kategori" src="https://github.com/user-attachments/assets/73ee4e30-17b5-463a-821c-3a26ae7fc04b" />
<img width="1877" height="877" alt="data di admin" src="https://github.com/user-attachments/assets/a8d91238-2106-4b2c-ae91-bac87ab67597" />
<img width="1872" height="426" alt="transaksi" src="https://github.com/user-attachments/assets/a6b6cb4e-cce5-4e1f-ab5d-d10c25f8a6e3" />
<img width="1911" height="392" alt="data user" src="https://github.com/user-attachments/assets/c2e3a300-a685-4fad-b873-a61e372b8732" />










# Struktur Folder

```
toko_game/
│
├── admin/
├── user/
├── assets/
│   ├── css/
│   └── images/
├── index.php
├── koneksi.php
└── database.sql
```

---

# Panduan Menjalankan Backend dan Frontend di Lokal

## 1. Install XAMPP

Pastikan komputer sudah terpasang:

- XAMPP
- Apache
- MySQL
- PHP 8.x

---

## 2. Jalankan Apache dan MySQL

Buka XAMPP Control Panel kemudian tekan tombol:

- Start Apache
- Start MySQL

---

## 3. Copy Project

Salin folder:

```
toko_game
```

ke dalam folder:

```
C:\xampp\htdocs\
```

Sehingga menjadi:

```
C:\xampp\htdocs\toko_game
```

---

## 4. Membuat Database

Buka browser

```
http://localhost/phpmyadmin
```

Buat database baru dengan nama:

```
toko_game
```

---

## 5. Import Database

Klik database

```
toko_game
```

Pilih menu

```
Import
```

Kemudian pilih file

```
database.sql
```

Lalu klik

```
Go
```

---

## 6. Konfigurasi Koneksi Database

Buka file

```
koneksi.php
```

Pastikan isinya seperti berikut

```
<?php

$conn=mysqli_connect(
"localhost",
"root",
"",
"toko_game"
);

if(!$conn){
die("Koneksi gagal");
}

?>
```

---

## 7. Menjalankan Frontend

Buka browser

```
http://localhost/toko_game
```

Halaman utama akan menampilkan:

- Login User
- Register User

---

## 8. Menjalankan Backend Admin

Masuk ke halaman admin melalui alamat:

```
http://localhost/toko_game/admin/login.php
```

---

# Akun Login

## User

Silakan membuat akun melalui halaman:

```
http://localhost/toko_game/user/register.php
```

---

## Admin

Contoh akun admin:

Username

```
admin
```

Password

```
admin1
```

---

# Database

Nama Database

```
toko_game
```

---

# Relasi Tabel

- admin
- user
- kategori
- game
- keranjang
- transaksi
- detail_transaksi
- pembayaran

---

# Developer

Nama : Bangbang Ramadhan

NIM : 23552011177

Program Studi : Informatika

Universitas Teknologi Bandung

