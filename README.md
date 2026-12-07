# EVENTUNA — Portal Informasi Event & Manajemen Poin SKP Mahasiswa

EVENTUNA merupakan aplikasi web berbasis Laravel untuk memusatkan pengelolaan kegiatan kemahasiswaan di lingkungan perguruan tinggi. Aplikasi ini menyediakan fasilitas publikasi dan pengelolaan event oleh Organisasi Mahasiswa (Ormawa), serta proses verifikasi akun dan persetujuan event oleh Admin Kemahasiswaan.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | 8.3 atau lebih baru |
| Laravel | 13 |
| PostgreSQL | Database relasional |
| Node.js | Runtime JavaScript |
| npm | Package manager frontend |
| Vite | Frontend build tool |
| Tailwind CSS | Framework CSS |
| PHPUnit | Automated testing |

## Fitur Aplikasi

### Guest
- Melihat halaman utama EVENTUNA.
- Melihat katalog event yang dipublikasikan.
- Melihat detail event dan rundown kegiatan.
- Mengakses halaman login dan registrasi Ormawa.

### Admin Kemahasiswaan
- Mengakses dashboard Admin.
- Mengelola kategori event.
- Mengelola dan memverifikasi akun Ormawa.
- Menyetujui atau menolak pengajuan event.
- Mengelola data master dan paket event.

### Organisasi Mahasiswa (Ormawa)
- Melakukan registrasi akun Ormawa.
- Mengakses dashboard Ormawa.
- Melihat daftar pengajuan event miliknya.
- Mengajukan event beserta rundown kegiatan.
- Mengunggah poster event.

## Struktur Database

EVENTUNA menggunakan PostgreSQL sebagai sistem manajemen basis data. Struktur database dibangun menggunakan Laravel Migration dengan Primary Key dan Foreign Key untuk menjaga hubungan antartabel.

Entitas utama:
- `users`
- `roles`
- `master_fakultas`
- `master_jenis_ormawa`
- `master_kategori_event`
- `master_benefit_skp`
- `master_paket_events`
- `events`
- `event_rundowns`

Diagram Entity Relationship Diagram (ERD) dapat dilihat pada:

[Dokumentasi ERD](docs/ERD.md)

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP 8.3 atau lebih baru.
- Composer.
- PostgreSQL Server.
- Ekstensi PHP `pdo_pgsql` dan `pgsql`.
- Node.js dan npm.
- Git.

## Instalasi dan Konfigurasi

### 1. Clone Repository

```bash
git clone <URL_REPOSITORY>
cd EVENTUNA
```

Ganti `<URL_REPOSITORY>` dengan URL repository GitHub EVENTUNA.

### 2. Install Dependency

Install dependency Laravel:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

Jika menggunakan PowerShell Windows dan perintah `npm` tidak dapat dijalankan, gunakan:

```powershell
npm.cmd install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```powershell
Copy-Item .env.example .env
```

Buat database PostgreSQL dengan nama `eventuna`, kemudian sesuaikan konfigurasi database pada file `.env`:

```env
APP_NAME=EVENTUNA
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=eventuna
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan konfigurasi PostgreSQL lokal.

Jangan membagikan atau mengunggah file `.env` yang berisi kredensial pribadi ke repository publik.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat tabel database dan mengisi data awal yang dibutuhkan aplikasi.

### 6. Build Frontend

```bash
npm run build
```

Pada PowerShell Windows, dapat menggunakan:

```powershell
npm.cmd run build
```

### 7. Buat Storage Link

```bash
php artisan storage:link
```

### 8. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Akun Demo

Akun berikut disediakan oleh seeder untuk keperluan pengujian aplikasi.

| Role | Email | Password |
|---|---|---|
| Admin | admin@eventuna.ac.id | password123 |
| Ormawa | himti@vokasi.unair.ac.id | password123 |

Gunakan akun demo hanya untuk keperluan pengembangan dan pengujian lokal.

## Automated Testing

EVENTUNA menggunakan PHPUnit untuk menjalankan pengujian otomatis pada fitur aplikasi.

### Konfigurasi Database Testing

Buat database PostgreSQL terpisah untuk pengujian, misalnya:

```text
eventuna_testing
```

Atur koneksi database testing pada file `.env.testing`:

```env
APP_ENV=testing
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=eventuna_testing
DB_USERNAME=postgres
DB_PASSWORD=your_password

SESSION_DRIVER=array
QUEUE_CONNECTION=sync
CACHE_STORE=array
```

Sesuaikan kredensial PostgreSQL dengan perangkat masing-masing.

**Penting:** Gunakan database khusus testing agar data aplikasi utama tidak terhapus atau berubah saat pengujian.

### Menjalankan Migration dan Seeder Testing

```bash
php artisan migrate:fresh --seed --env=testing
```

### Menjalankan Automated Test

```bash
php artisan test
```

Hasil pengujian yang telah diverifikasi pada pengembangan:

**17 tests passed — 58 assertions.**

Pengujian mencakup verifikasi autentikasi, hak akses berdasarkan role, pengelolaan kategori event, pengajuan event, rundown, serta pengelolaan dan approval Ormawa.

## Pembagian Tugas Kelompok

| Anggota | Tanggung Jawab |
|---|---|
| Anggota 1 | Autentikasi, Role-Based Access Control (RBAC), Master Kategori Event, dan pengajuan event |
| Anggota 2 | Layouting Blade, dashboard, pengelolaan Ormawa, dan approval event |
| Anggota 3 | Automated testing, dokumentasi README, ERD, dan konfigurasi Docker (opsional) |
| Anggota 4 | Laporan menggunakan Laravel Query Builder dan review Pull Request |

## Kontribusi Anggota 3

Pekerjaan Anggota 3 dalam proyek EVENTUNA mencakup:

- Menyiapkan dan menjalankan automated testing menggunakan PHPUnit.
- Memastikan database testing PostgreSQL terpisah dari database pengembangan.
- Menyusun dokumentasi struktur database dalam bentuk ERD.
- Menyusun dokumentasi instalasi dan penggunaan aplikasi melalui README.
- Mendokumentasikan cara menjalankan automated testing.

## Catatan Pengembangan

Beberapa fitur lanjutan dapat dikembangkan sesuai pembagian tugas kelompok dan integrasi antaranggota. Dokumentasi ini menjelaskan struktur serta fitur yang telah tersedia berdasarkan implementasi repository saat ini.
---
**EVENTUNA — Portal Informasi Event & Manajemen Poin SKP Mahasiswa**
Proyek UAS Pemrograman Web.