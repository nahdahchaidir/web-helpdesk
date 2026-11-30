# Helpdesk Pengaduan Layanan

Aplikasi helpdesk untuk pelapor membuat tiket dan petugas menanggapi serta mengelola statusnya.

## Fitur

### Pelapor

- Registrasi, login, dan logout
- Dashboard ringkasan tiket milik sendiri
- Membuat pengaduan serta melihat, mencari, memfilter, mengubah, dan menghapus tiket milik sendiri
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

Pembuatan pengaduan hanya tersedia untuk pelapor. Pengguna hanya dapat melihat tiket miliknya sendiri; petugas dapat melihat semua tiket.

### Status tiket

| Status aplikasi | Makna |
|---|---|
| Baru | Open |
| Diproses | In Progress |
| Selesai | Resolved |
| Ditutup | Closed |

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

Test memakai SQLite in-memory sehingga tidak mengubah `database/database.sqlite`. Daftar kasus uji ada di [docs/qa/test-plan.md](docs/qa/test-plan.md).

## Dokumentasi

- [Database: ERD, kamus data, index](docs/database/README.md)
- [Test plan](docs/qa/test-plan.md)
- [Laporan temuan QA](docs/qa/bug-report.md)

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Petugas | petugas@contoh.test | password |
| Pelapor | user@contoh.test | password |

Database SQLite lokal, file `.env`, dependency terpasang, dan hasil build tidak disimpan di Git.
