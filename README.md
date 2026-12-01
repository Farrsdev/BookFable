# BookFable : Website Toko Buku & Pustaka Multi-Role

**BookFable** adalah aplikasi web toko buku berbasis **Laravel** dan **SQLite** dengan pemisahan peran **Tamu (Guest)**, **Pelanggan (User)**, dan **Pengelola Toko (Admin)**. Aplikasi ini dirancang dengan nuansa hangat toko buku independen (kertas krem, rak kayu, dan tata letak arsip minimalis) serta dilengkapi fitur katalog pencarian real-time, keranjang belanja, manajemen alamat, checkout transaksi, cetak struk, kartu anggota digital, live chat, dan laporan penjualan bulanan.

---

## Teknologi yang Digunakan

- **Backend:** PHP & Laravel 12
- **Database:** SQLite (`database/database.sqlite`)
- **Frontend:** Blade Template, Bootstrap 5.3, Bootstrap Icons, Custom Bookshop CSS (`public/css/simperpus.css`)
- **Testing:** PHPUnit / Pest (33 Feature Tests, 226 Assertions)

---

## Instalasi & Menjalankan Proyek

1. **Install dependensi PHP**
   ```bash
   composer install
   ```
2. **Konfigurasi lingkungan & key aplikasi**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan pada file `.env` koneksi database mengarah ke SQLite:
   ```env
   DB_CONNECTION=sqlite
   ```
3. **Jalankan migrasi, seeder, dan storage link**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
4. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`

### Akun Default (Seeder)
| Peran | Email | Password |
|---|---|---|
| **Admin Toko** | `admin@gmail.com` | `Admin12345` |
| **Pelanggan (User)** | `siswa@gmail.com` | `Siswa12345` |

---

## Struktur Database (SQLite)

Aplikasi menggunakan 8 tabel bisnis utama:
- `users`: Data akun Admin dan Pelanggan (termasuk `nomor_anggota`, `telepon`, `nik`, `role`).
- `categories`: Kategori rak buku beserta kode klasifikasi DDC (`nama`, `kode_ddc`, `deskripsi`).
- `books`: Katalog buku (`judul`, `isbn`, `penulis`, `penerbit`, `tahun_terbit`, `harga`, `stok`, `cover`, `sinopsis`).
- `carts`: Keranjang belanja aktif per pelanggan.
- `user_addresses`: Daftar alamat pengiriman tersimpan milik pelanggan.
- `transactions`: Data nota pembelian (`kode_transaksi`, `total_item`, `total_harga`, `metode_pembayaran`, `status`, `alamat_pengiriman`).
- `transaction_items`: Rincian buku pada setiap transaksi.
- `messages`: Riwayat pesan live chat antara Pelanggan dan Admin (terhubung opsional ke transaksi).

---

## Fitur & Tangkapan Layar (Screenshots)

### 1. Halaman Publik & Autentikasi

#### Katalog Buku (Landing Page)
Pengunjung dapat menelusuri katalog buku, mencari buku berdasarkan judul, penulis, penerbit, atau ISBN secara instan (Live Search AJAX), menyaring berdasarkan lorong kategori DDC dan ketersediaan stok, serta mengurutkan harga atau abjad.

![Landing Page Katalog Buku](screenshoot/landingpage.png)

#### Tentang Toko (About Us)
Menampilkan profil toko buku BookFable, visi dan prinsip layanan, panduan 4 tahap pemesanan buku, serta akses kontak ke pustakawan/admin toko.

![Halaman About Us](screenshoot/about.png)

#### Masuk Akun (Login)
Halaman autentikasi pengguna dengan tampilan dua panel bergaya buku terbuka (*Ex-Libris*). Sistem otomatis mengarahkan pengguna ke dashboard sesuai perannya (Admin atau Pelanggan).

![Halaman Login](screenshoot/login.png)

#### Daftar Akun Pelanggan (Register)
Pendaftaran akun pelanggan baru dengan validasi nama lengkap, nomor telepon (10–13 digit), NIK (16 digit unik), email unik, dan password kombinasi huruf, angka, serta simbol. Nomor anggota (`MBR-YYYY-XXXX`) dibuat otomatis.

![Halaman Register](screenshoot/register.png)

---

### 2. Fitur Pelanggan (User)

#### Dashboard Pelanggan
Menampilkan ringkasan isi keranjang saat ini, total riwayat pesanan, total belanja selesai, filter periode bulan/tahun, pratinjau kartu anggota *Ex-Libris*, dan catatan pesanan terbaru.

![Dashboard Pelanggan](screenshoot/user/dashboard.png)

#### Katalog Buku Pelanggan
Pelanggan yang sudah login mendapatkan akses penuh ke seluruh halaman katalog (pagination), dapat melihat modal sinopsis detail buku, serta menambahkan buku langsung ke keranjang belanja dengan pengaturan jumlah.

![Katalog Buku Pelanggan](screenshoot/user/katalog.png)

#### Keranjang Belanja & Checkout
Pelanggan dapat mencentang buku yang ingin dibeli, mengubah jumlah pembelian secara real-time, mengelola buku alamat pengiriman (tambah/edit/hapus alamat), memilih metode pembayaran (`QRIS`, `Transfer Bank`, `E-Wallet`, atau `Tunai / COD`), dan melakukan checkout. Stok buku otomatis terpotong saat checkout.

![Keranjang Belanja](screenshoot/user/keranjang.png)

#### Transaksi Saya & Riwayat Pembelian
Menampilkan pesanan aktif yang sedang menunggu konfirmasi admin (dengan opsi batalkan pesanan yang otomatis mengembalikan stok, chat admin terkait pesanan, dan cetak struk) serta arsip riwayat transaksi selesai/dibatalkan.

![Transaksi Pelanggan](screenshoot/user/transaksi.png)

#### Kartu Member Digital
Kartu identitas resmi pelanggan BookFable lengkap dengan nomor induk anggota, status keanggotaan, dan tombol cetak kartu.

![Kartu Member Digital](screenshoot/user/kartumember.png)

#### Edit Profil Pelanggan
Pelanggan dapat memperbarui nama lengkap, nomor telepon, NIK, serta mengganti kata sandi akun secara mandiri.

![Edit Profil Pelanggan](screenshoot/user/profil.png)

---

### 3. Fitur Pengelola Toko (Admin)

#### Dashboard Admin (Ringkasan Toko)
Menampilkan pita pembukuan terpadu (omzet penjualan, status transaksi, koleksi katalog, dan aktivitas pelanggan) dengan filter bulan/tahun, log nota pesanan terbaru, serta peringatan inventaris buku dengan stok menipis (`<= 5` buku).

![Dashboard Admin](screenshoot/admin/home.png)

#### Manajemen Katalog Buku & Kategori
Admin dapat menambah buku baru (dengan validasi ISBN-13 dan upload sampul), mengedit data/stok buku, menghapus buku (terproteksi: hanya dapat dihapus jika stok `0` dan tidak berada di keranjang pelanggan), serta mengelola CRUD kategori buku lewat modal kategori.

![Katalog Buku Admin](screenshoot/admin/katalog.png)

#### Manajemen Transaksi & Kasir
Admin dapat memverifikasi pesanan masuk dari berbagai pelanggan (`Selesaikan` atau `Batal` dengan pengembalian stok otomatis), mencatat penjualan kasir langsung, mencetak struk resmi, dan menelusuri arsip penjualan berdasarkan periode atau status.

![Transaksi Admin](screenshoot/admin/transaksi.png)

#### Live Chat Pelanggan
Pusat pesan real-time bagi admin untuk membalas pertanyaan pelanggan terkait ketersediaan buku, rekomendasi bacaan, maupun tindak lanjut pesanan tertentu.

![Live Chat Admin](screenshoot/admin/chat.png)

#### Laporan Penjualan & Audit Stok Bulanan
Menampilkan ringkasan performa bulanan, jurnal transaksi bulanan, dan tabel audit inventaris stok per judul buku. Dilengkapi fitur **Cetak PDF** dan **Export CSV / Excel**.

![Laporan Penjualan Admin](screenshoot/admin/laporan.png)

#### Data Pelanggan Terdaftar
Menampilkan daftar seluruh akun terdaftar beserta nomor anggota, kontak, peran, jumlah transaksi, total belanja, serta akses ke kartu member masing-masing pelanggan.

![Data Pelanggan Admin](screenshoot/admin/datapelanggan.png)

#### Pengaturan Profil Admin
Halaman pengelolaan profil akun administrator (ubah nama, telepon, NIK, dan kata sandi).

![Profil Admin](screenshoot/admin/profil.png)

---

## Pengujian (Testing)

Untuk menjalankan seluruh pengujian otomatis (Feature Tests):

```bash
php artisan test
```
