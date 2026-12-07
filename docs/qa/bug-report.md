# Laporan Temuan QA

Tingkat: **Tinggi** = fitur utama gagal · **Sedang** = fitur tidak bisa dipakai / risiko data · **Rendah** = kosmetik atau kualitas kode.

| ID     | Judul                                                                        | Tingkat | Status     |
| ------ | ---------------------------------------------------------------------------- | ------- | ---------- |
| BUG-01 | Halaman profil tidak bisa diakses                                            | Sedang  | Diperbaiki |
| BUG-02 | Tiket gagal dibuat jika database hanya di-migrate tanpa seed                 | Tinggi  | Diperbaiki |
| BUG-03 | Seeder memakai id status yang ditulis langsung                               | Rendah  | Diperbaiki |
| BUG-04 | `ExampleTest` selalu gagal                                                   | Rendah  | Diperbaiki |
| BUG-05 | Kolom foreign key belum ber-index                                            | Rendah  | Diperbaiki |
| BUG-06 | Sebagian antarmuka masih berbahasa Inggris dan memakai tombol bawaan Breeze  | Sedang  | Diperbaiki |
| BUG-07 | Halaman error (403, 404, dan lainnya) masih bawaan Laravel berbahasa Inggris | Rendah  | Diperbaiki |

---

## BUG-01: Halaman profil tidak bisa diakses

**Tingkat:** Sedang · **Status:** Diperbaiki

**Temuan:** `ProfileController`, view `resources/views/profile/*`, dan `ProfileTest` sudah tersedia, tetapi route profil tidak didaftarkan di `routes/web.php` dan layout aplikasi tidak menautkan halaman profil.

**Perbaikan:** route `profile.edit` dan `profile.update` kini tersedia untuk kedua role, halaman profil ditautkan dari sidebar, dan pengujian profil dijalankan kembali. Penghapusan akun sengaja tidak diaktifkan karena menghapus user juga menghapus tiket dan tanggapannya (lihat R-02).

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

## BUG-06: Sebagian antarmuka masih berbahasa Inggris dan memakai tombol bawaan Breeze

**Tingkat:** Sedang · **Status:** Diperbaiki

**Temuan:** `APP_LOCALE=en` dan belum ada folder `lang/`, sehingga pesan validasi ("The subject field is required."), pesan login gagal ("These credentials do not match our records."), keterangan waktu ("1 day ago"), dan halaman lupa/atur ulang kata sandi masih berbahasa Inggris. Judul tab peramban masih "Laravel". Tombol dan kolom input di halaman profil serta halaman akun lain masih bergaya bawaan Breeze (abu-abu, huruf kapital, garis fokus ungu).

**Perbaikan:** `APP_NAME=Helpdesk` dan `APP_LOCALE=id` (juga menjadi nilai bawaan di `config/app.php`), terjemahan di `lang/id/` dan `lang/id.json`, bahasa Carbon mengikuti bahasa aplikasi, serta komponen `primary-button`, `secondary-button`, `text-input`, dan `input-label` diseragamkan dengan gaya halaman login. Dijaga oleh `LocalizationTest`.

## BUG-07: Halaman error masih bawaan Laravel berbahasa Inggris

**Tingkat:** Rendah · **Status:** Diperbaiki

**Temuan:** pelapor yang membuka tiket orang lain melihat halaman putih "403 Forbidden", dan alamat yang salah menampilkan "404 Not Found".

**Perbaikan:** halaman `resources/views/errors/` untuk kode 403, 404, 419, 429, 500, dan 503 dalam bahasa Indonesia dengan tema aplikasi serta tombol kembali ke Dashboard. Halaman ini tidak bergantung pada hasil build Vite agar tetap tampil saat server bermasalah.

---

## Rekomendasi

| ID   | Temuan                                                                                                                                          | Saran                                                                                                                                                            | Status                                                                                                                                             |
| ---- | ----------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- |
| R-01 | Pelapor masih bisa mengubah dan menghapus tiket yang sudah **Selesai** atau **Ditutup**.                                                        | Kunci ubah/hapus untuk pelapor jika status bukan "Baru".                                                                                                         | **Diterapkan.** Pelapor hanya dapat mengubah atau menghapus tiket berstatus Baru; setelah itu hanya bisa menanggapi. Dijaga oleh `TicketLockTest`. |
| R-02 | Menghapus user ikut menghapus semua tiket **dan tanggapannya** (cascade). Jika akun petugas dihapus, tanggapannya di tiket pelapor ikut hilang. | Penghapusan akun tidak diekspos di halaman profil. Sebelum mengaktifkannya, pertimbangkan `nullOnDelete()` untuk `replies.user_id` atau soft delete untuk users. | Dicegah: hapus akun tidak tersedia di aplikasi (`ProfileTest::test_account_cannot_be_deleted_from_the_application`).                               |
| R-03 | Kode tiket hanya 4 karakter acak per hari; jika kebetulan kembar, insert gagal (500) karena kolom unik. Peluangnya kecil.                       | Ulangi pembuatan kode bila sudah dipakai, atau pakai nomor urut.                                                                                                 | **Diterapkan.** `Ticket::generateCode()` membuat kode baru bila sudah dipakai.                                                                     |
| R-04 | `role` dan `priority` disimpan sebagai string bebas; batasannya hanya ada di validasi aplikasi.                                                 | Konstanta/enum PHP di model. Mengubah kolom ke CHECK constraint di SQLite membutuhkan rebuild tabel, jadi sengaja belum dilakukan.                               | Tetap dijaga di validasi aplikasi.                                                                                                                 |
| R-05 | Karakter `%` dan `_` pada kotak pencarian dianggap wildcard SQL.                                                                                | Escape kedua karakter sebelum dipakai di `LIKE`.                                                                                                                 | **Diterapkan.** Dijaga oleh `TicketLockTest::test_search_treats_percent_and_underscore_as_plain_text`.                                             |
