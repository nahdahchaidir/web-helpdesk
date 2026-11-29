# Laporan Temuan QA

Tingkat: **Tinggi** = fitur utama gagal · **Sedang** = fitur tidak bisa dipakai / risiko data · **Rendah** = kosmetik atau kualitas kode.

| ID | Judul | Tingkat | Status |
|---|---|---|---|
| BUG-01 | Halaman profil tidak bisa diakses | Sedang | Terbuka (butuh keputusan tim) |
| BUG-02 | Tiket gagal dibuat jika database hanya di-migrate tanpa seed | Tinggi | Diperbaiki |
| BUG-03 | Seeder memakai id status yang ditulis langsung | Rendah | Diperbaiki |
| BUG-04 | `ExampleTest` selalu gagal | Rendah | Diperbaiki |
| BUG-05 | Kolom foreign key belum ber-index | Rendah | Diperbaiki |

---

## BUG-01: Halaman profil tidak bisa diakses
**Tingkat:** Sedang · **Status:** Terbuka

**Temuan:** `ProfileController`, view `resources/views/profile/*`, dan `ProfileTest` ada, tetapi route `profile.edit`, `profile.update`, `profile.destroy` tidak didaftarkan di `routes/web.php`. File `layouts/navigation.blade.php` (satu-satunya yang menautkan profil) juga tidak dipakai oleh layout aplikasi.

**Langkah reproduksi:** login lalu buka `/profile`.
**Hasil:** 404 Not Found. **Seharusnya:** halaman profil tampil, atau fiturnya memang tidak ada.

**Rekomendasi:** pilih salah satu:
1. Fitur profil dipakai: tambahkan di grup `auth` pada `routes/web.php`
   ```php
   Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
   Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
   Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   ```
   lalu tambahkan tautan "Profil" di `layouts/app.blade.php`. Perhatikan catatan R-02 sebelum mengaktifkan hapus akun.
2. Fitur profil tidak dipakai: hapus `ProfileController`, `ProfileUpdateRequest`, `resources/views/profile`, `layouts/navigation.blade.php`, dan `tests/Feature/ProfileTest.php`.

Sementara itu `ProfileTest` ditandai *skipped* agar hasil test tidak merah.

## BUG-02: Tiket gagal dibuat jika database hanya di-migrate tanpa seed
**Tingkat:** Tinggi · **Status:** Diperbaiki

**Temuan:** status tiket (Baru, Diproses, Selesai, Ditutup) sebelumnya hanya diisi oleh `DatabaseSeeder`. Script `composer setup` menjalankan `php artisan migrate --force` **tanpa** `--seed`, sehingga tabel `statuses` kosong. Saat tiket dibuat, `status_id` bernilai NULL dan insert gagal (500 Server Error). Dropdown filter status di daftar tiket juga kosong.

**Langkah reproduksi (sebelum perbaikan):** `php artisan migrate:fresh` (tanpa seed) → registrasi akun → buat kategori lewat database → buat tiket.
**Hasil:** error `NOT NULL constraint failed: tickets.status_id`.

**Perbaikan:** migration `2026_01_02_000000_seed_ticket_statuses` mengisi 4 status standar. Seeder diubah memakai `firstOrCreate` agar tidak menggandakan status. Dijaga oleh test DB-03, DB-12, TK-03.

## BUG-03: Seeder memakai id status yang ditulis langsung
**Tingkat:** Rendah · **Status:** Diperbaiki

`'status_id' => ($i % 4) + 1` menganggap id status selalu 1–4. Jika urutan atau id berubah, tiket demo mendapat status yang salah atau gagal di-insert. Sekarang memakai id dari objek status hasil lookup.

## BUG-04: `ExampleTest` selalu gagal
**Tingkat:** Rendah · **Status:** Diperbaiki

Test bawaan mengharapkan `/` mengembalikan 200, padahal `/` memang di-redirect ke `/dashboard`. Test diganti menjadi `test_home_redirects_to_dashboard`.

## BUG-05: Kolom foreign key belum ber-index
**Tingkat:** Rendah · **Status:** Diperbaiki

SQLite tidak membuat index otomatis untuk kolom FK, sehingga filter, hitungan dashboard, dan daftar tanggapan melakukan full table scan. Index ditambahkan lewat migration `2026_01_03_000000_add_indexes_to_helpdesk_tables` (rincian di `docs/database/README.md`).

---

## Rekomendasi (perlu keputusan tim, belum diubah)

| ID | Temuan | Saran |
|---|---|---|
| R-01 | Pelapor masih bisa mengubah dan menghapus tiket yang sudah **Selesai** atau **Ditutup**. | Kunci ubah/hapus untuk pelapor jika status bukan "Baru". |
| R-02 | Menghapus user ikut menghapus semua tiket **dan tanggapannya** (cascade). Jika akun petugas dihapus, tanggapannya di tiket pelapor ikut hilang. Saat ini belum bisa terjadi lewat aplikasi karena halaman profil mati (BUG-01). | Ganti `replies.user_id` ke `nullOnDelete()` atau pakai soft delete untuk users. |
| R-03 | Kode tiket hanya 4 karakter acak per hari; jika kebetulan kembar, insert gagal (500) karena kolom unik. Peluangnya kecil. | Ulangi pembuatan kode bila sudah dipakai, atau pakai nomor urut. |
| R-04 | `role` dan `priority` disimpan sebagai string bebas; batasannya hanya ada di validasi aplikasi. | Konstanta/enum PHP di model. Mengubah kolom ke CHECK constraint di SQLite membutuhkan rebuild tabel, jadi sengaja belum dilakukan. |
| R-05 | Karakter `%` dan `_` pada kotak pencarian dianggap wildcard SQL. | Escape kedua karakter sebelum dipakai di `LIKE`. |
