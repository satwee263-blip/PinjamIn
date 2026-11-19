# PinjamIn - Sistem Informasi Peminjaman Barang Sekolah Berbasis Website

> **Tagline:** *"Pinjam Mudah, Kelola Terarah."*

PinjamIn adalah aplikasi web berbasis Laravel dan MySQL yang dirancang khusus untuk memfasilitasi dan mendigitalisasi pengelolaan peminjaman peralatan serta inventaris sekolah (laboratorium komputer, multimedia, fasilitas kelas, dan sarana olahraga).

---

## 🚀 Fitur Utama

### 1. Autentikasi & Otorisasi Berbasis Peran (Role)
- **Registrasi Akun Siswa**: Siswa dapat mendaftar mandiri menggunakan Nama Lengkap, Nomor Induk Siswa (NIS), Email, dan Password.
- **Login Terpusat**: Pengalihan otomatis ke dashboard sesuai peran:
  - Siswa ➡️ `/siswa/dashboard`
  - Admin ➡️ `/admin/dashboard`
- **Role Middleware**: Memastikan hak akses terisolasi secara ketat sehingga siswa tidak dapat mengakses panel administrasi sekolah.

### 2. Fitur Siswa
- **Dashboard Siswa**: Sapaan personal, ringkasan statistik (total peminjaman, menunggu verifikasi, sedang dipinjam, selesai dikembalikan), pengingat barang yang harus dikembalikan, dan akses cepat ke katalog.
- **Katalog Barang**: Tampilan card modern dengan indikator stok, pencarian teks, filter kategori, filter ketersediaan stok, dan pagination.
- **Detail Barang**: Informasi mendalam (spesifikasi, foto, kondisi fisik, lokasi penyimpanan ruang/lemari). Jika stok 0, tombol peminjaman dinonaktifkan otomatis.
- **Pengajuan Peminjaman**: Formulir pengajuan interaktif dengan validasi kuantitas stok dinamis, tanggal pinjam, batas kembali, dan keperluan peminjaman.
- **Riwayat Transaksi Siswa**: Rekap status peminjaman (`pending`, `approved`, `returned`, `rejected`) lengkap dengan detail riwayat dan bukti pengembalian.
- **Pengaturan Profil & Password**: Siswa dapat memperbarui identitas dan mengubah kata sandi akun secara mandiri.

### 3. Fitur Administrator
- **Dashboard Admin**: Ringkasan metrik inventaris dan transaksi, daftar pengajuan terbaru, tombol aksi cepat, serta *alert* pemantauan barang dengan stok menipis (≤ 4 unit).
- **Manajemen Kategori (CRUD)**: Kelola kategori inventaris. Dilengkapi proteksi keamanan database yang mencegah penghapusan kategori jika masih digunakan oleh barang.
- **Manajemen Barang (CRUD)**: Tambah, edit, upload foto (tersimpan di storage publik), pantau stok, kondisi, dan lokasi. Dilengkapi proteksi penghapusan jika barang memiliki riwayat transaksi.
- **Manajemen Pengguna (CRUD)**: Kelola akun siswa dan administrator, pencarian NIS/email, reset kata sandi, serta proteksi penghapusan akun yang sedang aktif atau memiliki riwayat transaksi.
- **Persetujuan Peminjaman (Approval Workflow)**:
  - **Setujui (Approve)**: Menggunakan **Database Transaction** dan **Pessimistic Locking (`lockForUpdate`)** untuk mengurangi stok barang secara aman dan mencegah *race condition*.
  - **Tolak (Reject)**: Menolak pengajuan dengan opsi catatan alasan penolakan tanpa mengubah stok barang.
- **Pengembalian Barang (Returns Workflow)**:
  - Pencatatan pengembalian barang aktif.
  - Memulihkan kuantitas stok barang kembali ke inventaris secara aman.
  - Proteksi anti *double-increment* (mencegah penambahan stok ganda).
  - Cetak bukti tanda terima pengembalian resmi berformat cetak / PDF.
- **Laporan & Rekapitulasi**:
  - Filter laporan berdasarkan status peminjaman dan rentang tanggal.
  - Ringkasan total transaksi dan akumulasi unit barang dipinjam.
  - Fitur cetak laporan langsung ke printer atau ekspor ke PDF.
- **Profil Admin**: Pengaturan nama, email, dan pembaruan kata sandi admin.

---

## 🎨 Tema & Desain Antarmuka

Aplikasi didesain untuk kenyamanan desktop resolusi 1440 × 900 px (dan tetap responsif di tablet/mobile) dengan palet warna resmi:
- **Primary Green**: `#159B68`
- **Dark Green**: `#086052`
- **Light Green**: `#DFF5E9`
- **Background**: `#F7FBF9`
- **White**: `#FFFFFF`
- **Main Text**: `#073B36`
- **Secondary Text**: `#66817B`
- **Border**: `#DCEBE5`
- **Danger**: `#FF6B6B`

---

## 🗄️ Struktur Database & ERD

Nama Database: **`db_pinjamin`**

### Tabel Utama:
1. **`users`**: Data pengguna (id, name, nis, email, password, role `[admin, siswa]`, timestamps).
2. **`categories`**: Kategori barang (id, category_name, description, timestamps).
3. **`items`**: Data barang inventaris (id, category_id, item_name, item_code, stock, condition, location, description, image, timestamps).
4. **`loans`**: Data pengajuan peminjaman (id, user_id, approved_by, loan_date, due_date, status `[pending, approved, rejected, returned]`, purpose, timestamps).
5. **`loan_details`**: Rincian barang per transaksi (id, loan_id, item_id, quantity, timestamps).
6. **`returns`**: Data serah terima pengembalian barang (id, loan_id, received_by, return_date, condition, notes, timestamps).

---

## 🔑 Kredensial Akun Bawaan (Seeder)

Database telah dilengkapi dengan akun bawaan dan data dummy realistis:

### 1. Akun Administrator
- **Email**: `admin@pinjamin.sch.id`
- **Password**: `password123`
- **Peran**: Administrator Sekolah

### 2. Akun Siswa (5 Akun Terdaftar)
| Nama Siswa | NIS | Email | Password |
|---|---|---|---|
| **Ahmad Pratama** | `20241001` | `ahmad@pinjamin.sch.id` | `password123` |
| **Siti Nurhaliza** | `20241002` | `siti@pinjamin.sch.id` | `password123` |
| **Budi Santoso** | `20241003` | `budi@pinjamin.sch.id` | `password123` |
| **Dewi Lestari** | `20241004` | `dewi@pinjamin.sch.id` | `password123` |
| **Rizky Ramadhan** | `20241005` | `rizky@pinjamin.sch.id` | `password123` |

*(Catatan: Anda juga dapat mendaftarkan akun siswa baru melalui halaman registrasi)*.

---

## 🛠️ Panduan Menjalankan Aplikasi Dari Awal

### 1. Prasyarat Sistem
- **PHP**: Versi 8.2 atau 8.3 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`).
- **Composer**: Versi 2.x.
- **MySQL / MariaDB**: Berjalan aktif di port MySQL Anda (pada Laragon default port `3308` atau `3306`).

### 2. Konfigurasi Lingkungan (`.env`)
Pastikan file `.env` telah sesuai dengan konfigurasi database MySQL:
```env
APP_NAME=PinjamIn
APP_ENV=local
APP_KEY=base64:D4RGRaUcYBrpfw1xBTqD3hzTUuM+wsH5Cf1LQa2HUjM=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=db_pinjamin
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Migrasi Database & Seeder Data
Jalankan perintah berikut di terminal root proyek:
```bash
php artisan migrate:fresh --seed
```

### 4. Menghubungkan Storage Gambar
Pastikan direktori storage publik telah terhubung:
```bash
php artisan storage:link
```

### 5. Menjalankan Server Aplikasi
Jalankan server lokal Laravel:
```bash
php artisan serve
```
Buka browser dan akses alamat:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 🧪 Menjalankan Pengujian Otomatis (Unit & Feature Tests)

Untuk memvalidasi integritas seluruh fitur, otentikasi peran, siklus hidup peminjaman, serta proteksi pengurangan/pemulihan stok:
```bash
php artisan test
```
Seluruh 8 skenario pengujian dengan 34 assertions akan dijalankan dan terverifikasi **PASSED (100%)**.
