# Bisnis Center — Aplikasi Toko & Kasir Peralatan Sekolah

**Bisnis Center** adalah aplikasi manajemen toko dan kasir (Point of Sales) peralatan sekolah berbasis web yang dibangun menggunakan framework **Laravel 11**. Aplikasi ini dilengkapi dengan katalog belanja publik, integrasi **Asisten AI (Google Gemini)** untuk rekomendasi produk, sistem kasir transaksi cepat, serta panel admin lengkap dengan laporan export PDF/Excel.

---

## 🌟 Fitur Utama

### 🛍️ Public & Catalog
- **Katalog Produk Sekolah**: Pencarian nama produk dan filter berdasarkan kategori (Alat Tulis, Buku Pelajaran, Perlengkapan Belajar, dll.).
- **Desain Modern & Responsif**: Berbasis tema kustom dengan nuansa hijau profesional dan estetika tinggi.

### 🤖 Asisten AI (Gemini AI)
- **Floating Button AI**: Tombol melayang di pojok kanan bawah untuk kemudahan akses percakapan AI.
- **Sidebar Chatbot AI**: Rekomendasi kebutuhan peralatan sekolah berbasis AI secara interaktif.
- **Panel Rekomendasi Produk**: Pop-up panel produk pilihan AI yang muncul secara independen berdasarkan percakapan.
- **Pengaturan API Key Admin**: Manajemen Gemini API Key terenkripsi langsung melalui panel admin.

### 💳 Sistem Kasir (Point of Sales)
- **Interface Transaksi Cepat**: Pencarian produk instan, penambahan ke keranjang, dan kalkulasi total otomatis.
- **Perhitungan Kembalian**: Penghitungan uang bayar dan kembalian secara tepat.
- **Cetak Struk**: Fitur cetak struk belanja fisik/PDF dengan tata letak ringkas.

### 📊 Panel Administrasi
- **Dashboard Statistik**: Monitoring total transaksi, jumlah produk, pendapatan harian, dan kasir aktif.
- **Kelola Produk**: Tambah, edit, hapus, upload foto produk, atur stok, dan kategori.
- **Kelola Kasir**: Pembuatan akun kasir baru dan fitur toggle aktif/nonaktifkan akun.
- **Riwayat Transaksi**: Filter laporan berdasarkan periode tanggal, kasir, atau nama produk beserta modal detail rincian belanja.
- **Export Laporan Penjualan**: Laporan transaksi dapat di-export ke format **PDF (mPDF)** dan **Excel (PhpSpreadsheet)**.
- **Pengaturan Sistem**: Pengaturan Gemini API Key yang tersimpan secara terenkripsi dalam database.

---

## 🛠️ Teknologi yang Digunakan

- **Framework Backend**: Laravel 11 (PHP 8.2+)
- **Database**: SQLite / MySQL
- **Frontend**: Laravel Blade, Vanilla CSS (Custom Theme), Bootstrap 5, FontAwesome
- **PDF Generator**: `mpdf/mpdf`
- **Excel Generator**: `phpoffice/phpspreadsheet`
- **AI Integration**: Google Gemini API (`gemini-1.5-flash`)

---

## ⚙️ Panduan Instalasi & Penggunaan

### 1. Prasyarat
Pastikan sistem Anda telah terinstal:
- PHP >= 8.2
- Composer
- Node.js & NPM (Opsional untuk pembentukan aset)

### 2. Langkah Instalasi

1. **Clone / Download Repository**
   ```bash
   git clone https://github.com/username/bisnis-center.git
   cd bisnis-center
   ```

2. **Instal Depedensi PHP**
   ```bash
   composer install
   ```

3. **Salin File Lingkungan (.env)**
   ```bash
   cp .env.example .env
   ```

4. **Generate Key Aplikasi**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeder Data Awal**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat Symlink Storage untuk Upload Gambar**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser di `http://127.0.0.1:8000`.

---

## 🔑 Akun Login Default

Aplikasi dilengkapi dengan data seeder awal untuk pengujian:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@bisniscenter.com` | `password` |
| **Kasir** | `kasir@bisniscenter.com` | `password` |

---

## ⚙️ Konfigurasi Asisten AI Gemini

1. Login sebagai **Admin** (`admin@bisniscenter.com`).
2. Buka menu **Pengaturan** di sidebar navigasi admin.
3. Masukkan **Gemini API Key** Anda dari [Google AI Studio](https://aistudio.google.com/).
4. Klik **Simpan**. API Key akan disimpan secara terenkripsi dalam database dan Asisten AI siap digunakan oleh pengunjung di halaman catalog/shop.

---

## 📄 Lisensi

Project ini dikembangkan untuk penggunaan pengelolaan Bisnis Center Sekolah. All rights reserved.
