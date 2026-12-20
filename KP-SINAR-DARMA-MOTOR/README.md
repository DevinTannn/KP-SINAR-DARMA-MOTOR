# 🏍️ Sinar Darma Motor KM 5

### 📦 Sistem Informasi Pencatatan Barang Masuk dan Keluar

<p align="center">
  Aplikasi berbasis web untuk membantu pengelolaan persediaan barang, transaksi barang masuk, barang keluar, dan data supplier pada Sinar Darma Motor KM 5.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-Framework-red?logo=laravel" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-Backend-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/Status-Development-blue" alt="Development">
</p>

---

## 📖 Tentang Aplikasi

Sinar Darma Motor KM 5 merupakan usaha yang bergerak di bidang penjualan suku cadang dan oli sepeda motor serta layanan perbaikan kendaraan.

Aplikasi ini dikembangkan untuk membantu pemilik usaha dan bagian gudang dalam mengelola persediaan barang. Melalui aplikasi ini, pengguna dapat mencatat barang masuk dan barang keluar, memantau jumlah stok, mengelola data supplier, serta melihat laporan transaksi dalam satu sistem yang terintegrasi.

Dengan tampilan yang sederhana dan mudah digunakan, aplikasi ini diharapkan dapat membantu proses pencatatan persediaan menjadi lebih mudah, cepat, teratur, dan mengurangi kesalahan pencatatan manual.

## ✨ Fitur Utama

| Fitur | Deskripsi |
|---|---|
| 📊 **Dashboard** | Menampilkan ringkasan informasi stok dan transaksi. |
| 👤 **Manajemen Pengguna** | Mengelola akun dan hak akses pengguna. |
| 📦 **Data Barang** | Menambahkan, mengubah, menghapus, dan melihat data barang. |
| 🏢 **Data Supplier** | Mengelola informasi pemasok barang. |
| 📥 **Barang Masuk** | Mencatat barang yang diterima dari supplier. |
| 📤 **Barang Keluar** | Mencatat barang yang keluar dari persediaan. |
| 📑 **Laporan** | Melihat informasi dan riwayat transaksi persediaan. |
| 📝 **Log Aktivitas** | Melihat riwayat aktivitas pengguna di dalam aplikasi. |

## 👥 Hak Akses Pengguna

Aplikasi memiliki dua jenis pengguna dengan hak akses yang berbeda.

### 👑 Owner
- Melihat dashboard.
- Mengelola akun pengguna.
- Melihat laporan persediaan.
- Memantau aktivitas sistem.

### 📋 Gudang
- Mengelola data barang.
- Mengelola data supplier.
- Mencatat transaksi barang masuk.
- Mencatat transaksi barang keluar.
- Memantau informasi persediaan sesuai hak akses.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| 🐘 PHP | Bahasa pemrograman utama. |
| 🚀 Laravel | Framework untuk membangun aplikasi web. |
| 🗄️ MySQL | Database untuk menyimpan data aplikasi. |
| 🎨 Tailwind CSS | Mengatur tampilan dan desain halaman. |
| 🌼 DaisyUI | Komponen antarmuka pengguna. |
| 📄 Blade | Template untuk menampilkan halaman aplikasi. |
| ⚡ JavaScript | Mendukung interaksi pada halaman. |

## 💻 Persyaratan Instalasi

Sebelum menjalankan aplikasi, pastikan komputer sudah memiliki:

- PHP sesuai versi Laravel yang digunakan.
- Composer.
- MySQL atau XAMPP.
- Node.js dan NPM.
- Git (opsional).

## 🚀 Cara Instalasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di komputer.

### 1. Clone Repository

Buka terminal atau CMD, kemudian jalankan:

```bash
git clone https://github.com/DevinTannn/KP-SINAR-DARMA-MOTOR
```

Masuk ke folder aplikasi:

```bash
cd KP-SINAR-DARMA-MOTOR
```

### 2. Install Dependencies

Install kebutuhan Laravel:

```bash
composer install
```

Install kebutuhan frontend:

```bash
npm install
```

### 3. Buat File Environment

Salin file `.env.example` menjadi `.env`.

Pada Windows, kamu dapat menyalinnya secara manual melalui File Explorer.

### 4. Generate Application Key

Jalankan perintah:

```bash
php artisan key:generate
```

### 5. Buat Database

Buka phpMyAdmin atau MySQL, kemudian buat database dengan nama:

```sql
CREATE DATABASE nama_database_kamu;
```

### 6. Atur Konfigurasi Database

Buka file `.env`, kemudian sesuaikan konfigurasi berikut:

```env
APP_NAME="Sinar Darma Motor"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_kamu
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada komputer masing-masing.

### 7. Jalankan Migrasi Database

Untuk membuat tabel database:

```bash
php artisan migrate
```

Jika aplikasi menyediakan data awal melalui seeder, jalankan:

```bash
php artisan db:seed
```

> ⚠️ **Perhatian:** Perintah `php artisan migrate:fresh --seed` akan menghapus seluruh tabel dan data yang sudah ada, kemudian membuat ulang database. Gunakan hanya jika memang ingin mengatur ulang database.

### 8. Jalankan Aplikasi

```bash
composer run dev
```

### 9. Buka Aplikasi

Buka browser dan kunjungi alamat berikut:

🌐 http://127.0.0.1:8000

Selamat! Aplikasi Sinar Darma Motor KM 5 sudah dapat dijalankan.

## 📜 Kebijakan Penggunaan

Aplikasi Sinar Darma Motor KM 5 dikembangkan untuk mendukung pengelolaan persediaan barang dan transaksi operasional usaha.

Dengan menggunakan aplikasi ini, pengguna diharapkan memperhatikan ketentuan berikut:

- 🔐 **Keamanan Akun:** Pengguna bertanggung jawab menjaga kerahasiaan username dan password masing-masing.
- 👥 **Hak Akses:** Pengguna hanya diperbolehkan mengakses fitur sesuai dengan hak akses yang diberikan.
- 📊 **Penggunaan Data:** Data barang, supplier, dan transaksi harus dimasukkan sesuai dengan kondisi sebenarnya.
- ⚠️ **Keakuratan Informasi:** Setiap transaksi yang dicatat harus diperiksa kembali untuk menghindari kesalahan data.
- 🚫 **Penyalahgunaan Sistem:** Pengguna tidak diperbolehkan menggunakan aplikasi untuk mengubah, menghapus, atau memanipulasi data tanpa kewenangan.
- 💾 **Keamanan Database:** Backup database secara berkala disarankan untuk mengurangi risiko kehilangan data.

Penggunaan aplikasi diharapkan dilakukan secara bertanggung jawab untuk menjaga keamanan dan keakuratan informasi persediaan.

## 🎨 Tampilan Aplikasi

Bagian ini dapat digunakan untuk menampilkan screenshot halaman aplikasi agar pengguna mendapatkan gambaran mengenai tampilan dan fitur yang tersedia.

Beberapa halaman yang dapat ditampilkan:

- 🔐 Halaman Login
- 📊 Halaman Dashboard
- 📦 Halaman Data Barang
- 🏢 Halaman Data Supplier
- 📥 Halaman Barang Masuk
- 📤 Halaman Barang Keluar
- 📑 Halaman Laporan
- 📝 Halaman Log Aktivitas

> 📸 Tambahkan screenshot asli aplikasi pada bagian ini.

## 🌙 Tampilan Antarmuka

Aplikasi dirancang dengan tampilan yang sederhana dan mudah digunakan, serta mendukung:

- ☀️ **Light Mode:** Tampilan terang untuk penggunaan sehari-hari.
- 🌙 **Dark Mode:** Tampilan gelap yang lebih nyaman dalam kondisi minim cahaya.
- 📱 **Responsive Design:** Menyesuaikan tampilan dengan ukuran layar perangkat.

## 🔄 Pembaruan Terbaru

### 🚀 Update 2.0

Update 2.0 merupakan pembaruan yang berfokus pada peningkatan tampilan, kenyamanan, dan kemudahan penggunaan aplikasi Sinar Darma Motor KM 5.

**Perubahan yang dilakukan:**

- 🎨 **UI Improvement:** Penyempurnaan tampilan antarmuka, termasuk penyesuaian warna, tata letak, ukuran elemen, dan konsistensi desain.
- 🔘 **Button Improvement:** Perbaikan tampilan tombol Filter dan Reset, termasuk penyesuaian ukuran, bentuk, warna, serta efek hover.
- ☀️ **Light Mode & Dark Mode:** Dukungan dua pilihan tema tampilan untuk meningkatkan kenyamanan pengguna.
- 📱 **Responsive Design:** Penyesuaian tampilan agar lebih nyaman digunakan pada berbagai ukuran layar.
- 📝 **Log Aktivitas:** Penyempurnaan tampilan halaman riwayat aktivitas pengguna agar informasi lebih mudah dibaca dan dipahami.

## 🎯 Tujuan Pengembangan

Aplikasi ini dikembangkan untuk:

- Mempermudah pencatatan barang masuk dan barang keluar.
- Membantu pemantauan jumlah stok barang.
- Mengelola informasi barang dan supplier.
- Mempermudah pencarian riwayat transaksi.
- Membantu penyusunan laporan persediaan.
- Meningkatkan keteraturan pengelolaan data persediaan.

## 👨‍💻 Tim Pengembang

Aplikasi ini dikembangkan oleh dua mahasiswa Program Studi Sistem Informasi, Fakultas Ilmu Komputer dan Rekayasa, Universitas Multi Data Palembang, sebagai bagian dari kegiatan Kerja Praktik.

| No. | Nama Pengembang |
|---|---|
| 1. | **Devin Tanjungan** |
| 2. | **Christian Witanto** |

**Proyek:** Sinar Darma Motor KM 5  
**Jenis:** Aplikasi Web  
**Status:** Development

---

<p align="center">
  🏍️ <b>Sinar Darma Motor KM 5</b>
  <br>
  <i>Mengelola Persediaan Menjadi Lebih Mudah dan Teratur.</i>
  <br>
  Made with Laravel
  <br>
  <br>
  © 2026 Devin Tanjungan &amp; Christian Witanto. All Rights Reserved.
</p>