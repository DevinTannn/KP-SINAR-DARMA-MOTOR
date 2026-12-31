# 🏍️ Sinar Darma Motor KM 5

### 📦 Sistem Informasi Pencatatan Barang Masuk dan Keluar

<p align="center">
  Aplikasi berbasis web untuk membantu pengelolaan persediaan barang, transaksi barang masuk dan keluar, data supplier, serta laporan persediaan pada Sinar Darma Motor KM 5.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-Framework-red?logo=laravel" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-Backend-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql" alt="MySQL">
  <img src="https://img.shields.io/badge/Status-Development-blue" alt="Development">
</p>

---

## 📖 Tentang Aplikasi

Sinar Darma Motor KM 5 merupakan usaha yang bergerak di bidang penjualan suku cadang dan oli sepeda motor serta layanan perbaikan kendaraan.

Aplikasi ini dikembangkan untuk membantu pemilik usaha dan bagian gudang dalam mengelola persediaan barang. Pengguna dapat melakukan pencatatan barang masuk dan barang keluar, memantau jumlah stok, mengelola data barang dan supplier, serta melihat laporan transaksi melalui satu sistem yang terintegrasi.

Aplikasi dilengkapi dengan antarmuka responsif, fitur pencarian dan filter, serta pengelolaan laporan untuk mempermudah pengguna dalam mengakses informasi. Dengan adanya sistem ini, proses pencatatan persediaan diharapkan menjadi lebih mudah, cepat, teratur, dan dapat mengurangi kesalahan pencatatan secara manual.

## ✨ Fitur Utama

| Fitur | Deskripsi |
|---|---|
| 📊 **Dashboard** | Menampilkan ringkasan persediaan, transaksi, pemantauan stok minimum, dan riwayat transaksi. |
| 👤 **Manajemen Pengguna** | Mengelola akun pengguna dan hak akses berdasarkan role. |
| 📦 **Data Barang** | Menambahkan, mengubah, menghapus, mencari, dan melihat data barang. |
| 🏢 **Data Supplier** | Mengelola informasi pemasok barang. |
| 📥 **Barang Masuk** | Mencatat penerimaan barang dari supplier beserta detail jumlah dan harga dalam satu transaksi. |
| 📤 **Barang Keluar** | Mencatat pengeluaran barang dari persediaan beserta detail barang dalam satu transaksi. |
| 📑 **Laporan Persediaan** | Menampilkan riwayat transaksi, barang terlaris, rekomendasi supplier termurah, dan informasi stok akhir. |
| 🗂️ **Arsip Laporan** | Menyimpan dan mengelola arsip laporan yang telah dibuat. |
| 🖨️ **Cetak Laporan** | Menampilkan laporan berdasarkan periode dan kategori serta mencetak atau menyimpannya dalam format PDF. |
| 📝 **Log Aktivitas** | Menampilkan riwayat aktivitas pengguna yang tercatat di dalam aplikasi. |

## 📑 Fitur Laporan

Fitur laporan digunakan untuk membantu Owner dan bagian Gudang dalam memantau aktivitas persediaan serta melihat informasi transaksi.

Sistem menyediakan enam kategori laporan:

| Kategori | Deskripsi |
|---|---|
| 📊 **Seluruh Laporan** | Menampilkan gabungan informasi barang masuk, barang keluar, barang terlaris, rekomendasi supplier, dan stok akhir. |
| 📥 **Barang Masuk** | Menampilkan riwayat penerimaan barang berdasarkan periode dan barang yang dipilih. |
| 📤 **Barang Keluar** | Menampilkan riwayat pengeluaran barang berdasarkan periode dan barang yang dipilih. |
| 🏆 **Barang Terlaris** | Menampilkan informasi barang berdasarkan jumlah barang yang paling banyak keluar. |
| 🏢 **Rekomendasi Supplier Termurah** | Menampilkan rekomendasi supplier berdasarkan harga pembelian barang yang paling rendah. |
| 📦 **Stok Akhir** | Menampilkan informasi persediaan barang berdasarkan jumlah stok yang tersedia. |

### 🔎 Filter Laporan

Pengguna dapat menyesuaikan informasi laporan menggunakan beberapa filter:

- Filter berdasarkan bulan.
- Filter berdasarkan tahun.
- Filter berdasarkan barang.
- Pemilihan kategori laporan.
- Perpindahan antara tampilan laporan dan tampilan cetak.

### 🗂️ Arsip Laporan

Fitur arsip laporan digunakan untuk mempermudah pengelolaan dan peninjauan laporan yang telah disimpan.

Fitur ini dilengkapi dengan:

- Menampilkan daftar arsip laporan.
- Pencarian dan filter arsip.
- Filter berdasarkan tahun dan status laporan.
- Melihat detail arsip laporan.
- Mengakses tampilan cetak laporan.
- Melakukan verifikasi atau penolakan laporan sesuai hak akses.
- Pagination untuk mempermudah navigasi data.

### 🖨️ Cetak dan Simpan PDF

Sistem menyediakan halaman cetak laporan yang memungkinkan pengguna untuk:

- Memilih jenis laporan yang ingin dicetak.
- Menentukan periode laporan.
- Memilih barang tertentu atau seluruh barang.
- Melihat hasil laporan sebelum dicetak.
- Mencetak laporan melalui browser.
- Menyimpan laporan dalam format PDF.
- Menggunakan nama dokumen PDF berdasarkan nama usaha, jenis laporan, dan periode.

## 👥 Hak Akses Pengguna

Aplikasi memiliki dua jenis pengguna dengan hak akses yang berbeda.

### 👑 Owner / Pemilik

- Melihat dashboard.
- Mengelola akun pengguna.
- Melihat laporan persediaan.
- Mengakses seluruh kategori laporan.
- Menggunakan filter laporan berdasarkan periode dan barang.
- Mengakses dan mengelola arsip laporan sesuai kewenangan.
- Mencetak atau menyimpan laporan dalam format PDF.
- Memantau aktivitas sistem.

### 📋 Gudang

- Melihat dashboard sesuai hak akses.
- Mengelola data barang.
- Mengelola data supplier.
- Mencatat transaksi barang masuk.
- Mencatat transaksi barang keluar.
- Mengakses menu laporan persediaan.
- Melihat riwayat barang masuk dan barang keluar.
- Melihat informasi barang terlaris.
- Melihat rekomendasi supplier termurah.
- Melihat informasi stok akhir.
- Menggunakan filter laporan berdasarkan periode dan barang.
- Mencetak atau menyimpan laporan dalam format PDF.

## ⚡ Fitur Pendukung

### 🔎 Pencarian dan Filter AJAX

Beberapa halaman pengelolaan data dilengkapi pencarian dan filter menggunakan AJAX sehingga hasil pencarian dapat diperbarui tanpa memuat ulang seluruh halaman.

Fitur ini mencakup:

- Pencarian data barang.
- Pencarian dan filter transaksi barang masuk.
- Pencarian dan filter transaksi barang keluar.
- Pencarian akun pengguna.
- Filter akun berdasarkan role.
- Filter transaksi berdasarkan tanggal.
- Reset pencarian dan filter.
- Navigasi pagination tanpa reload halaman.
- Dukungan tombol kembali dan maju pada browser.

### 📱 Responsive Design

Tampilan halaman menyesuaikan ukuran layar perangkat, dengan penyajian data yang disesuaikan untuk desktop maupun perangkat mobile.

### 🌙 Light Mode dan Dark Mode

Aplikasi menyediakan pilihan tema terang dan gelap untuk memberikan kenyamanan penggunaan dalam berbagai kondisi pencahayaan.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| 🐘 PHP | Bahasa pemrograman utama. |
| 🚀 Laravel | Framework untuk membangun aplikasi web. |
| 🗄️ MySQL | Database untuk menyimpan data aplikasi. |
| 🎨 Tailwind CSS | Mengatur tampilan dan desain halaman. |
| 🌼 DaisyUI | Komponen antarmuka pengguna. |
| 📄 Blade | Template untuk menampilkan halaman aplikasi. |
| ⚡ JavaScript | Mendukung interaksi dan fitur AJAX pada halaman. |

## 💻 Persyaratan Instalasi

Sebelum menjalankan aplikasi, pastikan komputer sudah memiliki:

- PHP sesuai persyaratan versi Laravel yang digunakan.
- Composer.
- MySQL atau XAMPP.
- Node.js dan NPM.
- Git (opsional).

## 🚀 Cara Instalasi

### 1. Clone Repository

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

Pada Windows, file dapat disalin secara manual melalui File Explorer.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Buat Database

Buka phpMyAdmin atau MySQL, kemudian buat database:

```sql
CREATE DATABASE nama_database_anda;
```

### 6. Atur Konfigurasi Database

Buka file `.env`, kemudian sesuaikan konfigurasi berikut:

```env
APP_NAME="Sinar Darma Motor"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada komputer masing-masing.

### 7. Jalankan Migrasi Database

Untuk membuat tabel database, jalankan:

```bash
php artisan migrate
```

Jika aplikasi menyediakan data awal melalui seeder, jalankan:

```bash
php artisan db:seed
```

> ⚠️ **Perhatian:** Perintah `php artisan migrate:fresh --seed` akan menghapus seluruh tabel beserta data yang sudah ada, kemudian membuat ulang database. Gunakan hanya jika memang ingin mengatur ulang database.

### 8. Jalankan Aplikasi

```bash
composer run dev
```

### 9. Buka Aplikasi

Buka browser dan kunjungi:

http://127.0.0.1:8000

Aplikasi Sinar Darma Motor KM 5 sudah dapat diakses apabila proses instalasi dan konfigurasi berhasil.

## 📜 Kebijakan Penggunaan

Aplikasi Sinar Darma Motor KM 5 dikembangkan untuk mendukung pengelolaan persediaan barang dan transaksi operasional usaha.

Dengan menggunakan aplikasi ini, pengguna diharapkan memperhatikan ketentuan berikut:

- 🔐 **Keamanan Akun:** Pengguna bertanggung jawab menjaga kerahasiaan username dan password masing-masing.
- 👥 **Hak Akses:** Pengguna hanya diperbolehkan mengakses fitur sesuai dengan hak akses yang diberikan.
- 📊 **Penggunaan Data:** Data barang, supplier, dan transaksi harus dimasukkan sesuai kondisi sebenarnya.
- ⚠️ **Keakuratan Informasi:** Setiap transaksi yang dicatat harus diperiksa kembali untuk menghindari kesalahan data.
- 🚫 **Penyalahgunaan Sistem:** Pengguna tidak diperbolehkan mengubah, menghapus, atau memanipulasi data tanpa kewenangan.
- 💾 **Keamanan Database:** Backup database secara berkala disarankan untuk mengurangi risiko kehilangan data.

Penggunaan aplikasi diharapkan dilakukan secara bertanggung jawab untuk menjaga keamanan dan keakuratan informasi persediaan.

## 🎨 Tampilan Aplikasi

Bagian ini dapat digunakan untuk menampilkan screenshot halaman aplikasi agar pengguna mendapatkan gambaran mengenai tampilan dan fitur yang tersedia.

Beberapa halaman yang dapat ditampilkan:

- 🔐 Halaman Login.
- 📊 Halaman Dashboard.
- 👤 Halaman Kelola Akun Pengguna.
- 📦 Halaman Data Barang.
- 🏢 Halaman Data Supplier.
- 📥 Halaman Barang Masuk.
- 📤 Halaman Barang Keluar.
- 📑 Halaman Laporan.
- 🗂️ Halaman Arsip Laporan.
- 🖨️ Halaman Cetak Laporan.
- 📝 Halaman Log Aktivitas.

> 📸 Tambahkan screenshot asli aplikasi pada bagian ini.

## 🌙 Tampilan Antarmuka

Aplikasi dirancang dengan tampilan yang sederhana, modern, dan mudah digunakan, serta mendukung:

- ☀️ **Light Mode:** Tampilan terang untuk penggunaan sehari-hari.
- 🌙 **Dark Mode:** Tampilan gelap yang lebih nyaman dalam kondisi minim cahaya.
- 📱 **Responsive Design:** Menyesuaikan tampilan dengan ukuran layar perangkat.
- ⚡ **AJAX Interaction:** Memperbarui hasil pencarian, filter, dan pagination tanpa memuat ulang seluruh halaman.
- 🎨 **Consistent UI:** Menjaga konsistensi warna, tombol, komponen, dan tata letak antarmuka.

## 🔄 Pembaruan Terbaru

### 🚀 Update 2.0

Update 2.0 berfokus pada peningkatan tampilan, kenyamanan, dan kemudahan penggunaan aplikasi Sinar Darma Motor KM 5.

**Perubahan yang dilakukan:**

- 🎨 **UI Improvement:** Penyempurnaan tampilan antarmuka, termasuk penyesuaian warna, tata letak, ukuran elemen, dan konsistensi desain.
- 🔘 **Button Improvement:** Perbaikan tampilan tombol Filter dan Reset, termasuk penyesuaian ukuran, bentuk, warna, serta efek hover.
- ☀️ **Light Mode & Dark Mode:** Dukungan dua pilihan tema tampilan.
- 📱 **Responsive Design:** Penyesuaian tampilan agar lebih nyaman digunakan pada berbagai ukuran layar.
- 📝 **Log Aktivitas:** Penyempurnaan tampilan halaman riwayat aktivitas pengguna agar informasi lebih mudah dibaca dan dipahami.

### ⚡ Update 2.1

Update 2.1 berfokus pada peningkatan interaksi pengguna dan kemudahan pengelolaan data.

**Perubahan yang dilakukan:**

- 🔎 **AJAX Search:** Pencarian data tanpa memuat ulang seluruh halaman.
- 🗂️ **AJAX Filter:** Filter data berdasarkan kategori, role, dan tanggal sesuai halaman.
- 📄 **AJAX Pagination:** Navigasi antarhalaman tanpa reload penuh.
- 👤 **Modernisasi Kelola Pengguna:** Penyempurnaan halaman pengelolaan akun untuk desktop dan mobile.
- 📱 **Responsive Data Display:** Penyajian data menggunakan kartu pada perangkat mobile dan tabel pada desktop.
- 🔄 **Browser Navigation:** Dukungan navigasi kembali dan maju pada browser.

### 📑 Update 2.2

Update 2.2 berfokus pada pengembangan fitur laporan dan perluasan akses informasi persediaan.

**Perubahan yang dilakukan:**

- 📋 **Akses Laporan untuk Gudang:** Menambahkan akses menu laporan bagi pengguna dengan role Gudang.
- 📊 **Enam Kategori Laporan:** Menyediakan laporan seluruh data, barang masuk, barang keluar, barang terlaris, rekomendasi supplier termurah, dan stok akhir.
- 🔎 **Filter Periode:** Menambahkan filter laporan berdasarkan bulan dan tahun.
- 📦 **Filter Barang:** Memungkinkan pengguna menampilkan laporan untuk barang tertentu.
- 🖨️ **Mode Cetak:** Menyediakan tampilan khusus untuk mempersiapkan laporan sebelum dicetak.
- 📄 **Cetak / Simpan PDF:** Memungkinkan laporan disimpan sebagai PDF melalui fitur cetak browser.
- 👥 **Pembagian Hak Akses:** Owner dan Gudang dapat mengakses informasi laporan sesuai hak akses masing-masing.

### 🏍️ Update 3.0

Update 3.0 berfokus pada penyempurnaan dashboard Owner, peningkatan pencatatan aktivitas, serta perbaikan tampilan dan konsistensi pengelolaan arsip laporan.

**Perubahan yang dilakukan:**

- 📊 **Dashboard Owner Improvement:** Penyempurnaan informasi dashboard untuk menampilkan ringkasan persediaan dan transaksi secara lebih informatif.
- 🔢 **Perbaikan Perhitungan Transaksi:** Menyesuaikan perhitungan jumlah barang masuk dan barang keluar berdasarkan detail transaksi agar informasi yang ditampilkan lebih akurat.
- 📅 **Ringkasan Transaksi Bulanan:** Menampilkan informasi jumlah transaksi barang masuk dan barang keluar berdasarkan periode bulanan.
- ⚠️ **Monitoring Stok Minimum:** Menambahkan informasi barang dengan jumlah stok rendah untuk membantu pemantauan persediaan.
- 🔎 **Pencarian Dashboard:** Menambahkan kemudahan pencarian pada informasi yang ditampilkan di dashboard.
- 📥 **Riwayat Barang Masuk:** Menampilkan detail transaksi barang masuk pada dashboard Owner.
- 📤 **Riwayat Barang Keluar:** Menampilkan detail transaksi barang keluar pada dashboard Owner.
- 📝 **Pencatatan Log Aktivitas:** Menyempurnakan pencatatan aktivitas pada pengelolaan data barang, termasuk perubahan data sebelum dan sesudah pembaruan.
- 🗂️ **Archive Page Improvement:** Menyempurnakan tampilan halaman arsip laporan agar lebih rapi dan mudah digunakan.
- 🔘 **Button Consistency:** Menyesuaikan tampilan tombol Filter dan Reset pada halaman arsip laporan Owner agar konsisten dengan halaman Gudang.
- 📱 **Responsive Improvement:** Mempertahankan kenyamanan tampilan halaman pada perangkat desktop maupun mobile.

## 🎯 Tujuan Pengembangan

Aplikasi ini dikembangkan untuk:

- Mempermudah pencatatan barang masuk dan barang keluar.
- Membantu pemantauan jumlah stok barang.
- Mengelola informasi barang dan supplier.
- Mempermudah pencarian riwayat transaksi.
- Membantu penyusunan laporan persediaan.
- Meningkatkan keteraturan pengelolaan data persediaan.
- Mengurangi ketergantungan pada pencatatan manual.
- Mempermudah pemantauan informasi persediaan oleh Owner dan bagian Gudang.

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
  <br><br>
  © 2026 Devin Tanjungan &amp; Christian Witanto. All Rights Reserved.
</p>