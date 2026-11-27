
# LabTrack | Sistem Peminjaman Aset & Inventaris Laboratorium

**LabTrack** adalah aplikasi web berbasis Laravel dan PostgreSQL untuk mengelola inventaris peralatan laboratorium serta alur peminjaman aset oleh mahasiswa dengan mekanisme persetujuan (*approval*) dan pembaruan stok otomatis.

---

## Fitur Utama

- **Autentikasi & Manajemen Role (`admin` & `user`)**
  - Login, Register, dan Logout berbasis Session Laravel dengan proteksi CSRF (`@csrf`) dan regenerasi sesi.
  - Pembatasan hak akses menggunakan Middleware (`EnsureUserIsAdmin`) dan Authorization Policy (`ItemPolicy`, `BorrowingPolicy`).
- **Dashboard Ringkasan Statistik**
  - 4 *Summary Cards* (Total Aset, Stok Tersedia, Sedang Dipinjam, Menunggu Persetujuan) yang menyesuaikan role pengguna.
  - Daftar 5 transaksi peminjaman terbaru & panel peringatan aset dengan stok menipis/habis khusus Admin.
- **Master Data Kategori (`categories`)**
  - CRUD penuh khusus Admin dengan validasi `unique` dan proteksi hapus jika kategori masih memiliki barang terkait.
- **Master Data Aset (`items`)**
  - CRUD penuh khusus Admin; tampilan katalog *read-only* untuk Mahasiswa.
  - Pencarian *case-insensitive* (`ilike` PostgreSQL) berdasarkan nama/kode barang serta filter kategori.
  - Indikator *badge* stok otomatis: **Tersedia** (Hijau), **Menipis** (Kuning, &le; 3), dan **Habis** (Merah, 0).
- **Transaksi Peminjaman (`borrowings`) & Otomatisasi Stok**
  - Mahasiswa mengajukan peminjaman dengan validasi stok tersedia dan dapat membatalkan pengajuan selama status masih `pending`.
  - Admin dapat menyetujui (**Approve**), menolak (**Reject** dengan alasan wajib), atau menandai pengembalian (**Mark as Returned**).
  - Pemotongan dan penambahan stok berjalan secara atomik menggunakan `DB::transaction()` dan *row-level locking* (`lockForUpdate()`) melalui **Action Pattern** (`ApproveBorrowingAction` & `ReturnBorrowingAction`).

---

## Tech Stack & Arsitektur

- **Backend:** Laravel (PHP 8.4) dengan arsitektur **Slim MVC + Action Pattern**
- **Database:** PostgreSQL 17 (Eloquent ORM)
- **Web Server / Proxy:** Caddy 2 Alpine
- **Frontend:** Blade Template + Bootstrap 5.3 + Bootstrap Icons (CDN)
- **Containerization:** Docker & Docker Compose (`php:8.4-fpm-alpine`, `caddy:2-alpine`, `postgres:17-alpine`)

---

## Cara Menjalankan Aplikasi (Docker)

### Prasyarat
- Docker & Docker Compose v2

### Langkah Instalasi

1. **Clone repository:**
   ```bash
   git clone <URL_REPOSITORY_GITHUB>
   cd labtrack
   ```

2. **Salin contoh file environment, lalu isi .env dengan credentials valid:**
   ```
   cp .env.example .env
   ```

3. **Build dan jalankan container:**
   ```bash
   UID=$(id -u) GID=$(id -g) docker compose up -d --build
   ```

4. **Install dependency PHP, generate app key, dan jalankan migrasi + seeder:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   ```

5. **Buka aplikasi di browser:**
   ```
   http://localhost:8000
   ```

---

## Akun Demo (Hasil Seeder)

| Role | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin Lab** | Admin Lab | `admin@labtrack.test` | `password` |
| **User / Mahasiswa** | Budi Santoso | `budi@labtrack.test` | `password` |
| **User / Mahasiswa** | Siti Rahmawati | `siti@labtrack.test` | `password` |

---

## Tim Pengembang

| Nama Anggota    | NIM        | Fokus Pengerjaan                                                                                                                                                                                                                 |
|:----------------|:-----------|:---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| *Abdul Richard* | *10123905* | Docker Setup, Database & ORM, Auth, Middleware, Layout UI, Dashboard, CRUD Aset, Transaksi Peminjaman (Actions & Policies), Pengujian Manual, ERD, Dokumentasi & Laporan, Deployment ke VPS via CI/CD Github Actions untuk Demo. |
| *Iqbal Sheva Maulana*     | *10124163*    | CRUD Kategori (`feat/categories`), Dokumentasi & Laporan.                                                                                                                                                                        |

---
