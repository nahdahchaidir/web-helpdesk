# Helpdesk Pengaduan Layanan

Aplikasi helpdesk untuk pelapor membuat tiket dan petugas menanggapi serta mengelola statusnya.

## Fitur

### Pelapor

- Registrasi, login, dan logout
- Dashboard ringkasan tiket milik sendiri
- Membuat pengaduan serta melihat, mencari, dan memfilter tiket milik sendiri
- Mengubah atau menghapus tiket selama statusnya masih **Baru**; setelah ditangani petugas, tiket hanya dapat ditanggapi
- Melihat riwayat tanggapan dan membalas tiket sendiri
- Melihat dan memperbarui profil

### Petugas

- Login dan logout
- Dashboard ringkasan seluruh tiket
- Melihat dan mengelola semua tiket, termasuk pencarian berdasarkan judul, kode, dan nama pelapor
- Memfilter tiket berdasarkan status, kategori, dan tanggal pembuatan
- Menangani tiket baru atau balasan pelapor dari menu **Tanggapan**
- Mengubah status tiket, membalas tiket, dan mengelola kategori
- Melihat dan memperbarui profil

Pembuatan pengaduan hanya tersedia untuk pelapor. Antarmuka, pesan validasi, dan halaman error menggunakan bahasa Indonesia. Pengguna hanya dapat melihat tiket miliknya sendiri; petugas dapat melihat semua tiket.

### Status tiket

| Status aplikasi | Makna |
|---|---|
| Baru | Open |
| Diproses | In Progress |
| Selesai | Resolved |
| Ditutup | Closed |

## Website online

**https://helpdesk-production-8cce5b0b.up.railway.app**

Login dengan akun demo di bagian bawah halaman ini.

## Teknologi

- PHP 8.3+
- Laravel 13
- SQLite
- Node.js dan npm untuk aset frontend

## Menjalankan secara lokal

Dari direktori root project:

```bash
composer install
npm install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
```

Jalankan server Laravel:

```bash
php artisan serve
```

Di terminal lain, jalankan Vite untuk pengembangan frontend:

```bash
npm run dev
```

Buka http://127.0.0.1:8000.

## Pengujian

```bash
php artisan test
```

Test memakai SQLite in-memory sehingga tidak mengubah `database/database.sqlite`. Test juga dijalankan otomatis oleh GitHub Actions (`.github/workflows/tests.yml`) setiap ada push ke `main` dan setiap Pull Request. Daftar kasus uji ada di [docs/qa/test-plan.md](docs/qa/test-plan.md).

## Deploy

Aplikasi di-deploy ke [Railway](https://railway.com) memakai `Dockerfile` di root project:

- Image dibangun dalam tiga tahap: dependensi Composer, build aset Vite, lalu aplikasi yang dijalankan FrankenPHP (PHP 8.4).
- `docker/start.sh` dijalankan setiap container start: membuat database SQLite di volume jika belum ada, menjalankan migrasi, mengisi data demo hanya saat database pertama kali dibuat, lalu menyalakan server.
- Database SQLite disimpan di volume Railway yang dipasang di `/data`, sehingga data tetap ada saat server restart atau di-deploy ulang.

Variabel lingkungan di Railway: `APP_NAME=Helpdesk`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, `APP_LOCALE=id`, `DB_CONNECTION=sqlite`, `DB_DATABASE=/data/database.sqlite`, `SESSION_DRIVER=database`, `SESSION_SECURE_COOKIE=true`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=log`, `LOG_CHANNEL=stderr`.

Deploy ulang setelah ada perubahan:

```bash
railway up --service helpdesk
```

## Dokumentasi

- [Database: ERD, kamus data, index](docs/database/README.md)
- [Test plan](docs/qa/test-plan.md)
- [Laporan temuan QA](docs/qa/bug-report.md)

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Petugas | petugas@contoh.test | password |
| Pelapor | user@contoh.test | password |

Jika `.env` dibuat sebelum pembaruan ini, ubah `APP_NAME=Helpdesk` dan `APP_LOCALE=id` agar nama aplikasi dan bahasa Indonesia aktif.

Database SQLite lokal, file `.env`, dependency terpasang, dan hasil build tidak disimpan di Git.
