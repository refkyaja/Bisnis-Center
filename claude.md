# Bisnis Center

Website toko sekolah (Bisnis Center) yang menjual peralatan sekolah seperti pensil, buku, penggaris, dll. Dibangun dengan Laravel 11, Blade, Bootstrap 5, dan MySQL. Desain mengikuti template WhisperCart (Bootstrap 5, template Furni dari Untree.co, CC-BY 3.0).

## ATURAN PENULISAN KODE (WAJIB DIPATUHI)

Kode di project ini harus terlihat seperti ditulis manual oleh siswa SMK, bukan hasil generate.

1. **DILARANG menulis komentar di dalam kode.** Tidak ada `//`, tidak ada `/* */`, tidak ada JSDoc, tidak ada komentar Blade `{{-- --}}`. Kode harus bersih tanpa dokumentasi inline.
2. **Kode harus sederhana.** Tidak boleh ada abstraksi berlebihan, design pattern, class helper, atau utility generik yang tidak perlu.
3. **Hindari sintaks yang terlihat aneh atau canggih**: destructuring bertingkat, optional chaining bertumpuk, ternary bersarang, arrow function di dalam arrow function, reduce, IIFE, regex rumit. Pakai `if`, `for`, dan `function` biasa.
4. **Yang penting jalan dan tidak error.** Utamakan kode yang lurus dan mudah dibaca daripada kode yang pintar.
5. Nama variabel boleh campur Indonesia/Inggris seperti (`hasil`, `daftar`, `produk`, `cekLogin`).
6. Pesan error untuk pengguna ditulis dalam Bahasa Indonesia.
7. Tampilkan data dari database memakai Blade `{{ }}` yang sudah auto-escape, bukan `{!! !!}`, supaya tidak ada celah XSS.

8. **DILARANG membuat migration baru hanya untuk menambah kolom ke tabel yang sudah ada.** Kalau perlu menambah atau mengubah kolom di tabel yang sudah ada (contoh: tambah kolom `role` dan `aktif` ke tabel `users`), langsung edit file migration yang sudah ada, jangan buat file migration baru.

Aturan ini berlaku untuk semua perubahan berikutnya, tanpa perlu diingatkan lagi.

## Tech Stack

- **Backend**: Laravel 11
- **Auth**: Laravel Breeze (Blade)
- **Frontend**: Blade + Bootstrap 5 + CSS WhisperCart
- **Database**: MySQL
- **AI**: Gemini API (key disimpan di `.env`)
- **Grafik**: Chart.js
- **Print struk**: `window.print()` dengan CSS `@media print`

## Struktur Project

```
BisnisCenter/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── KasirController.php
│   │   │   ├── ProdukController.php
│   │   │   ├── TransaksiController.php
│   │   │   ├── LaporanController.php
│   │   │   └── AiController.php
│   │   └── Middleware/
│   │       ├── CekAdmin.php
│   │       └── CekKasir.php
│   └── Models/
│       ├── User.php
│       ├── Produk.php
│       └── Transaksi.php
├── database/
│   └── migrations/
│       ├── create_produks_table.php
│       └── create_transaksis_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php        template publik (navbar, footer)
│       │   ├── admin.blade.php      template admin (sidebar admin)
│       │   └── kasir.blade.php      template kasir (sidebar kasir)
│       ├── admin/
│       │   ├── index.blade.php      dashboard utama admin
│       │   ├── produk.blade.php     kelola produk
│       │   ├── transaksi.blade.php  riwayat transaksi
│       │   ├── kasir.blade.php      kelola akun kasir
│       │   └── laporan.blade.php    laporan penjualan
│       ├── kasir/
│       │   └── index.blade.php      input transaksi dan print struk
│       ├── index.blade.php          landing page publik
│       ├── shop.blade.php           katalog produk
│       └── ai.blade.php             chat AI rekomendasi produk
├── routes/
│   └── web.php
└── .env
```

## Role dan Akses Halaman

| Role  | Halaman yang bisa diakses |
|-------|--------------------------|
| User  | `/`, `/shop`, `/ai` — halaman publik, tidak butuh login |
| Admin | `/admin/*` — akses penuh ke semua halaman admin |
| Kasir | `/kasir/*` — input transaksi dan print struk |

- Halaman publik (`/`, `/shop`, `/ai`) tidak butuh login sama sekali.
- `/login` menangani masuk untuk admin dan kasir, lalu redirect sesuai role.
- Semua route `/admin/*` dilindungi middleware `CekAdmin`.
- Semua route `/kasir/*` dilindungi middleware `CekKasir`.
- Kolom `role` di tabel `users` berisi nilai `admin` atau `kasir`.

## Routes (web.php)

```
GET  /                  → halaman landing page
GET  /shop              → katalog produk
GET  /ai                → chat AI
POST /ai/chat           → kirim pesan ke Gemini API

GET  /admin             → dashboard admin
GET  /admin/produk      → kelola produk
POST /admin/produk      → tambah produk
PUT  /admin/produk/{id} → edit produk
DELETE /admin/produk/{id} → hapus produk
GET  /admin/transaksi   → riwayat transaksi
GET  /admin/kasir       → kelola akun kasir
POST /admin/kasir       → tambah akun kasir
GET  /admin/laporan     → laporan penjualan

GET  /kasir             → dashboard kasir
POST /kasir/transaksi   → simpan transaksi baru
GET  /kasir/struk/{id}  → print struk transaksi
```

## Fitur Per Halaman

### admin/index.blade.php — Dashboard Utama
- Kartu statistik: total produk tersedia, produk terjual hari ini, total transaksi hari ini, total pendapatan hari ini, jumlah produk stok hampir habis, jumlah produk stok habis
- Grafik transaksi 7 hari terakhir (line chart pakai Chart.js)
- Grafik top 5 produk terlaris (bar chart pakai Chart.js)
- Grafik pendapatan per minggu (pakai Chart.js)
- Tabel 5 transaksi terbaru dari kasir
- Notifikasi produk yang stoknya menipis
- Info aktivitas kasir hari ini (kasir siapa yang aktif, berapa transaksi)

### admin/produk.blade.php — Kelola Produk
- Tabel semua produk: foto, nama, harga, stok, kategori
- Tombol tambah produk, buka modal form (nama, harga, stok, kategori, upload foto)
- Tombol edit per baris, buka modal form terisi data lama
- Tombol hapus per baris dengan konfirmasi
- Filter produk by kategori
- Search produk by nama
- Stok otomatis berkurang ketika kasir mencatat transaksi
- Tombol print dan export daftar produk

### admin/transaksi.blade.php — Riwayat Transaksi
- Tabel semua transaksi yang diinput kasir
- Kolom: tanggal, jam, nama kasir, daftar produk, jumlah, total harga
- Filter by rentang tanggal, nama kasir, nama produk
- Total pendapatan otomatis berubah sesuai filter aktif
- Detail transaksi bisa dibuka per baris
- Tombol print dan export

### admin/kasir.blade.php — Kelola Akun Kasir
- Tabel daftar akun kasir yang terdaftar
- Kolom: nama, username, status aktif/nonaktif, jumlah transaksi, total pendapatan
- Tombol tambah akun kasir baru via modal form
- Tombol nonaktifkan / aktifkan akun kasir
- Lihat performa kasir: berapa transaksi, berapa total pendapatan yang dihasilkan

### admin/laporan.blade.php — Laporan Penjualan
- Pilih rentang tanggal laporan
- Rekap produk masuk (stok ditambah admin) vs produk keluar (terjual oleh kasir)
- Grafik tren penjualan harian/mingguan/bulanan
- Ringkasan total pendapatan, total produk terjual, transaksi terbanyak
- Tombol export PDF dan print laporan

### kasir/index.blade.php — Input Transaksi
- Daftar produk yang bisa dipilih (dari database)
- Input jumlah per produk
- Total harga dihitung otomatis
- Tombol proses transaksi: simpan ke tabel transaksi di MySQL
- Tombol print struk: buka dialog print browser dengan tampilan struk
- Struk berisi: nama toko Bisnis Center, tanggal dan jam, daftar produk + jumlah + harga satuan, total bayar, nama kasir yang login

### shop.blade.php — Katalog Produk
- Tampilkan semua produk dari database
- Filter by kategori
- Search by nama produk
- Floating button AI di pojok kanan bawah
- Klik floating button → sidebar AI muncul dari kanan

### ai.blade.php — Chat AI
- Halaman penuh khusus chat AI
- Layout: area chat di tengah, panel rekomendasi di kanan
- Bubble chat user (kanan) dan AI (kiri)
- Input teks di bawah + tombol kirim
- Panel rekomendasi: kartu produk hasil rekomendasi AI
- Produk pertama diberi label "TOP REKOMENDASI"

## Fitur AI (Gemini)

- AI menggunakan **Gemini API** (key di `.env` dengan nama `GEMINI_API_KEY`)
- Request ke Gemini dilakukan di backend (`AiController.php`), bukan dari frontend langsung
- Frontend kirim pesan user ke `/ai/chat` via fetch/AJAX
- Controller ambil daftar produk dari database, sertakan di system prompt Gemini
- AI wajib balas dalam format JSON: `{ "reply": "...", "recommended_ids": [1, 2, 3], "note": "..." }`
- Controller kembalikan JSON ke frontend
- Frontend tampilkan reply sebagai bubble chat dan kartu produk rekomendasi

## Database

### Tabel users (dari Laravel Breeze)
- `id`, `name`, `email`, `password`, `role` (enum: admin, kasir), `aktif` (boolean), `timestamps`

### Tabel produks
- `id`, `nama`, `harga`, `stok`, `kategori`, `foto`, `timestamps`

### Tabel transaksis
- `id`, `user_id` (kasir yang input), `total_harga`, `items` (JSON: produk + jumlah), `timestamps`

## Catatan Penting

- API key Gemini disimpan di `.env` sebagai `GEMINI_API_KEY`, diakses di controller dengan `env('GEMINI_API_KEY')`
- Pesan error dari manapun tidak boleh ditampilkan mentah ke pengguna, selalu tampilkan kalimat umum dalam Bahasa Indonesia
- Upload foto produk disimpan di `storage/app/public/produk/` dan diakses lewat `Storage::url()`
- Jalankan `php artisan storage:link` setelah setup
- Styling mengikuti tema WhisperCart yang sudah ada (warna hijau gelap, font, komponen Bootstrap)