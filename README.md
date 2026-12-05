# Sistem Manajemen Kos (SIM KOS)

Aplikasi web manajemen kos modern berbasis **Laravel 12**, **Laravel Breeze (Blade)**, **Tailwind CSS**, dan **MySQL**. Sistem ini dirancang untuk memudahkan pemilik kos dalam mengelola kamar, data penghuni, kontrak sewa, penerbitan tagihan otomatis, verifikasi pembayaran, serta pelaporan keuangan.

Proyek ini dikembangkan sebagai **tugas kelompok** mata kuliah **Pemrograman Web II** di **Universitas Pamulang**.

- **Dosen Pengampu**: Septa, S.Kom., M.Kom.

---

## 🎬 Video Demo

Tonton demo aplikasi di YouTube: **[https://youtu.be/sCcS1R7G7Xc](https://youtu.be/sCcS1R7G7Xc)**

[![Video Demo Aplikasi Manajemen Kos](https://img.youtube.com/vi/sCcS1R7G7Xc/hqdefault.jpg)](https://youtu.be/sCcS1R7G7Xc)

---

## 👥 Anggota Kelompok

| No | Nama |
|---|---|
| 1 | Agun Afriansah |
| 2 | Deni Romansyah |
| 3 | Firman Alfarezi |

---

## 🛠️ Stack Teknologi

- **Framework**: Laravel 12 (PHP 8.2+)
- **Autentikasi**: Laravel Breeze (Blade Components)
- **Database**: MySQL / MariaDB (XAMPP)
- **Styling UI**: Tailwind CSS (Responsif Mobile & Desktop)
- **Laporan & Dokumen**: `barryvdh/laravel-dompdf` (Cetak Kwitansi & Laporan PDF)
- **Visualisasi Data**: Chart.js (Grafik pendapatan 6 bulan terakhir)

---

## 🔑 Hak Akses & Akun Demo

Password untuk seluruh akun demo: `password`

| Role | Nama | Email | Deskripsi Hak Akses |
|---|---|---|---|
| **Admin** | Admin Kos | `admin@kos.com` | Akses penuh: CRUD kamar, CRUD penghuni, catat sewa, generate tagihan, verifikasi pembayaran, grafik & ekspor laporan PDF. |
| **Penghuni** | Budi Santoso | `budi@example.com` | Menempati Kamar A-01, melihat tagihan sendiri, upload bukti bayar, unduh kwitansi PDF. |
| **Penghuni** | Siti Rahayu | `siti@example.com` | Menempati Kamar B-01. |
| **Penghuni** | Ahmad Fauzi | `ahmad@example.com` | Menempati Kamar B-02. |
| **Penghuni** | Dewi Kartika | `dewi@example.com` | Menempati Kamar C-01. |
| **Penghuni** | Rizky Pratama | `rizky@example.com` | Riwayat sewa selesai (Kamar A-02). |

---

## 🚀 Panduan Instalasi (Windows + XAMPP)

### 1. Prasyarat Sistem
- Windows 10/11
- XAMPP dengan Apache & MySQL berjalan
- PHP versi 8.2+ dengan ekstensi `pdo_mysql`, `gd`, `intl`, `mbstring`, `fileinfo`, `zip` aktif di `php.ini`
- Composer dan Node.js terinstal
- Git terinstal

### 2. Clone Repository & Install Dependency
Buka terminal di folder `C:\xampp\htdocs`, lalu jalankan:
```powershell
git clone https://github.com/Agun22/manajemen-kos.git
cd manajemen-kos

# Install dependency PHP & JavaScript
composer install
npm install

# Salin file environment & generate APP_KEY
copy .env.example .env
php artisan key:generate
```

> **Catatan:** File `.env.example` bawaan menggunakan `DB_CONNECTION=sqlite`. Ubah pengaturan database di file `.env` menjadi MySQL seperti pada langkah 4.

### 3. Setup Database
1. Buka browser ke **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Buat database baru bernama: `kos_db` dengan collation `utf8mb4_unicode_ci`

### 4. Konfigurasi Environment & Migrasi
Buka terminal PowerShell di folder project (`C:\xampp\htdocs\manajemen-kos`):
```powershell
# 1. Pastikan file .env sudah menggunakan database kos_db:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=kos_db
# DB_USERNAME=root
# DB_PASSWORD=

# 2. Jalankan migrasi dan seeder demo
php artisan migrate:fresh --seed

# 3. Buat symbolic link storage untuk upload foto & bukti bayar
php artisan storage:link

# 4. Compile asset CSS & JS
npm run build
```

### 5. Menjalankan Aplikasi
Jalankan server development Laravel:
```powershell
php artisan serve
```
Akses aplikasi melalui browser:
👉 **[http://localhost:8000](http://localhost:8000)**

---

## ⏰ Menjalankan Scheduler Tagihan di Windows

Tagihan sewa bulanan otomatis dijadwalkan berjalan setiap awal bulan jam 00:01 via Artisan command `invoices:generate`.

### Cara 1: Untuk Keperluan Demo Lokal
Buka tab terminal PowerShell baru dan jalankan worker scheduler Laravel:
```powershell
php artisan schedule:work
```
Perintah ini akan terus berjalan di latar belakang dan memicu task sesuai jadwalnya.

### Cara 2: Tombol Manual di Dashboard Admin
Untuk demonstrasi langsung tanpa menunggu pergantian bulan, admin dapat mengklik tombol **"Generate Tagihan Bulan Ini"** pada halaman Dashboard Admin atau halaman Daftar Tagihan.

### Cara 3: Menjalankan Command Manual via CLI
```powershell
# Generate tagihan untuk bulan ini
php artisan invoices:generate

# Atau untuk periode spesifik
php artisan invoices:generate --periode=2026-11
```

---

## ✨ Fitur-Fitur Utama

### 1. Panel Admin (Pemilik Kos)
- **Dashboard Ringkas & Statistik**:
  - Okupansi kamar (terisi, kosong, perbaikan).
  - Pemasukan bersih bulan berjalan.
  - Jumlah tagihan belum bayar & lewat jatuh tempo.
  - Alert notifikasi konfirmasi bukti bayar baru.
  - Grafik batang tren pendapatan 6 bulan terakhir (Chart.js).
- **CRUD Data Kamar**:
  - Kode kamar unik (misal: A-01, B-01).
  - Tipe kamar (Standar, Deluxe, VIP), harga sewa per bulan, fasilitas.
  - Status kamar: Kosong, Terisi, Perbaikan.
  - Upload & preview foto kamar ke `storage/app/public/kamar`.
  - Filter pencarian dan pagination.
- **CRUD Data Penghuni**:
  - Data akun user (nama, email, password).
  - Biodata lengkap: nomor HP/WA, nomor KTP (16 digit unik), kontak darurat, alamat asal.
- **Transaksi Sewa Kamar**:
  - Hanya menampilkan kamar yang berstatus kosong (kamar terisi dicegah).
  - Otomatis mengubah status kamar menjadi **"Terisi"** saat penghuni masuk.
  - Tombol **"Checkout / Selesai Sewa"** otomatis mengembalikan status kamar menjadi **"Kosong"**.
- **Pengelolaan Tagihan**:
  - Generate otomatis & pencegahan duplikasi tagihan pada periode yang sama.
  - Auto-update status tagihan menjadi **"Terlambat"** jika melewati jatuh tempo (tgl 10).
- **Verifikasi Pembayaran Masuk**:
  - Melihat lampiran struk transfer penghuni.
  - Menerima pembayaran (tagihan otomatis berubah menjadi **"Lunas"**).
  - Menolak pembayaran dengan memberikan catatan/alasan penolakan kepada penghuni.
- **Laporan & Ekspor Dokumen**:
  - Rekapitulasi keuangan bulanan (total tagihan, total lunas, piutang).
  - Ekspor laporan bulanan ke format **PDF**.
  - Cetak kwitansi resmi pembayaran berstatus lunas ke format **PDF**.

### 2. Panel Penghuni
- **Dashboard Penghuni**:
  - Kartu informasi kamar aktif yang sedang ditempati.
  - Notifikasi tagihan belum bayar / lewat jatuh tempo.
  - Ringkasan riwayat pembayaran terbaru.
- **Tagihan Saya**:
  - Daftar riwayat semua tagihan bulanan.
  - Informasi nomor rekening tujuan transfer pengelola kos.
- **Konfirmasi Pembayaran**:
  - Pilihan metode transfer bank atau tunai.
  - Upload file bukti pembayaran (JPG/PNG/WEBP maks 2MB).
  - Status tagihan otomatis berubah menjadi **"Menunggu Verifikasi"**.
- **Riwayat & Kwitansi Digital**:
  - Melihat status konfirmasi dari pemilik kos (Diterima / Ditolak beserta alasannya).
  - Download kwitansi resmi PDF untuk setiap pembayaran yang telah diverifikasi diterima.
