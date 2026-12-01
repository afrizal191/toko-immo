# Toko Immo

Aplikasi web manajemen toko sederhana berbasis Laravel, dibuat sebagai tugas pengganti UTS mata kuliah Penerapan Teknologi Internet.

## Deskripsi

**Toko Immo** membantu pemilik toko kecil mencatat produk, pelanggan, dan transaksi penjualan secara terpusat, menggantikan pencatatan manual di buku.

Permasalahan yang diselesaikan:

- Data produk dan stok sulit dipantau jika dicatat manual.
- Total pesanan sering salah hitung.
- Riwayat transaksi pelanggan tidak terdokumentasi dengan rapi.

Aplikasi ini menghitung total pesanan otomatis, mengurangi stok saat pesanan dibuat, dan mengembalikan stok saat pesanan dibatalkan.

## Fitur Utama

- **Autentikasi**: register, login, dan logout (Laravel UI + Bootstrap). Semua halaman pengelolaan hanya bisa diakses setelah login.
- **Dashboard**: ringkasan jumlah produk, pelanggan, pesanan, pendapatan, pesanan terbaru, dan produk dengan stok menipis.
- **CRUD Kategori**: tambah, lihat, ubah, hapus kategori produk.
- **CRUD Produk**: dengan pilihan kategori, pencarian nama, filter kategori, pengurutan tabel berdasarkan harga dan stok (naik atau turun), dan perlindungan hapus untuk produk yang sudah ada di pesanan.
- **CRUD Pelanggan**: nomor telepon otomatis berformat `+62` dan unik, email opsional, serta pencarian.
- **CRUD Pesanan**: satu pesanan dapat berisi banyak produk (baris produk dinamis), total dihitung otomatis, stok berkurang otomatis, dan pembatalan mengembalikan stok. Penyimpanan memakai database transaction. Status pesanan: pending, dibayar, selesai, batal. Daftar pesanan dapat difilter berdasarkan status dan rentang tanggal.
- **Cetak struk** pesanan.
- **Laporan penjualan** (admin): filter tanggal, total pendapatan, 5 produk terlaris, dan dapat dicetak.
- **Kelola pengguna** (admin): mengubah peran akun antara kasir dan admin.
- **Validasi form** pada semua form input beserta pesan error dalam Bahasa Indonesia.
- **Proteksi CSRF** pada seluruh form.
- **Hak akses (authorization)**:

| Fitur                                    | Kasir | Admin |
| ---------------------------------------- | ----- | ----- |
| Dashboard                                | Ya    | Ya    |
| Kelola Pelanggan                         | Ya    | Ya    |
| Buat, ubah, dan cetak struk Pesanan      | Ya    | Ya    |
| Hapus Pesanan (Policy)                   | Tidak | Ya    |
| Kelola Kategori dan Produk (Middleware)  | Tidak | Ya    |
| Laporan dan Kelola Pengguna (Middleware) | Tidak | Ya    |

## Struktur Database

| Tabel            | Keterangan                                              |
| ---------------- | ------------------------------------------------------- |
| `users`          | Pengguna aplikasi, kolom `role` (`admin` / `kasir`)     |
| `kategoris`      | Kategori produk                                         |
| `produks`        | Produk, milik satu kategori                             |
| `pelanggans`     | Data pelanggan (telepon unik, email opsional)           |
| `pesanans`       | Pesanan, milik satu pelanggan dan dibuat oleh satu user |
| `pesanan_produk` | Tabel pivot detail pesanan (jumlah dan harga satuan)    |

Relasi:

- Kategori **1 - N** Produk
- Pelanggan **1 - N** Pesanan
- User **1 - N** Pesanan
- Pesanan **N - N** Produk (melalui `pesanan_produk`)

## Teknologi yang Digunakan

- PHP 8.1
- Laravel 10
- MySQL
- Laravel UI (autentikasi) dan Bootstrap 5
- Bootstrap Icons
- Blade Template
- Vite dan Sass
- Composer dan npm

## Cara Menjalankan Aplikasi

### Prasyarat

PHP 8.1 atau lebih baru, Composer, Node.js dan npm, serta MySQL (misalnya melalui Laragon atau XAMPP).

### Langkah-langkah

1. **Clone repository**

   ```bash
   git clone https://github.com/afrizal191/toko-immo.git
   cd toko-immo
   ```

2. **Install dependency**

   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment**

   ```bash
   copy .env.example .env      # Windows
   # cp .env.example .env      # macOS / Linux
   php artisan key:generate
   ```

4. **Buat database** kosong bernama `toko_sederhana` di MySQL, lalu sesuaikan `.env` jika perlu:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=toko_sederhana
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migration dan seeder** (seeder mengisi data contoh dan akun demo)

   ```bash
   php artisan migrate --seed
   ```

6. **Build aset frontend**

   ```bash
   npm run build
   ```

7. **Jalankan aplikasi**

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` di browser.

### Akun Demo

Akun berikut dibuat oleh seeder untuk keperluan demo lokal:

| Peran | Email              | Password |
| ----- | ------------------ | -------- |
| Admin | afrizal@gmail.com  | password |
| Kasir | gabriyan@gmail.com | password |

Akun yang mendaftar sendiri lewat halaman register otomatis berperan **kasir**. Admin dapat mengubah peran akun di menu **Pengguna**.

## Anggota Kelompok

| Nama              | NIM      | Kelas | Kontribusi                                                                                                                                                                                                                           |
| ----------------- | -------- | ----- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Afrizal Setiawan  | 10124191 | IF-5  | Setup proyek dan GitHub, rancangan database dan relasi, serta pembuatan fitur utama aplikasi (autentikasi, CRUD Kategori, Produk, Pelanggan, dan Pesanan, hak akses, struk, laporan,  README, dan kelola pengguna)                            |
| Gabriyan Talawata | 10124170 | IF-5  | Fitur filter status dan rentang tanggal di halaman Pesanan, pengurutan tabel Produk berdasarkan harga dan stok, pengujian seluruh fitur dan perbaikan bug, penambahan data contoh lewat seeder, serta dokumentasi dan report |

## Catatan

- File `.env` tidak disertakan di repository karena berisi konfigurasi sensitif. Gunakan `.env.example` sebagai acuan.
- Akun demo hanya untuk pengembangan lokal. Ganti password jika aplikasi dipublikasikan.
