# Test Execution Record: Helpdesk Pengaduan Layanan

## 1. Informasi Pengujian

| Informasi | Detail |
|---|---|
| Nama aplikasi | Helpdesk Pengaduan Layanan |
| Branch | dokumentasi-testing |
| Tanggal pengujian | Belum diisi |
| Penguji | Belum diisi |
| Versi aplikasi / commit | Belum diisi |

Dokumen ini digunakan untuk mencatat pelaksanaan pengujian aplikasi. Rincian kasus uji dan prosedur pengujian mengacu pada `test-plan.md`.

## 2. Pengujian Otomatis

Pengujian otomatis dilakukan menggunakan perintah `php artisan test`.

| No. | Modul Pengujian | Referensi | Status |
|---|---|---|---|
| 1 | Database | tests/Feature/Database | Belum dijalankan |
| 2 | Tiket | tests/Feature/TicketTest.php | Belum dijalankan |
| 3 | Hak akses | tests/Feature/AuthorizationTest.php | Belum dijalankan |
| 4 | Tanggapan | tests/Feature/ReplyTest.php | Belum dijalankan |
| 5 | Kategori | tests/Feature/CategoryTest.php | Belum dijalankan |
| 6 | Dashboard | tests/Feature/DashboardTest.php | Belum dijalankan |
| 7 | Profil | tests/Feature/ProfileTest.php | Belum dijalankan |
| 8 | Penguncian tiket dan pencarian | tests/Feature/TicketLockTest.php | Belum dijalankan |
| 9 | Bahasa dan halaman error | tests/Feature/LocalizationTest.php | Belum dijalankan |

## 3. Checklist Pengujian Manual

| ID | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|
| MAN-01 | Pengguna melakukan login | Pengguna dapat masuk sesuai kredensial dan hak aksesnya | Belum diuji |
| MAN-02 | Pengguna membuat tiket pengaduan | Tiket tersimpan dan dapat ditampilkan | Belum diuji |
| MAN-03 | Pengguna memberikan tanggapan | Tanggapan tersimpan dan tampil pada tiket terkait | Belum diuji |
| MAN-04 | Pengujian hak akses antarperan | Pengguna hanya dapat mengakses fitur sesuai hak aksesnya | Belum diuji |
| MAN-05 | Pengelolaan kategori | Data kategori dapat dikelola sesuai hak akses | Belum diuji |
| MAN-06 | Pengujian dashboard | Informasi dashboard ditampilkan sesuai data aplikasi | Belum diuji |
| MAN-07 | Pengujian profil pengguna | Profil dapat ditampilkan dan diperbarui | Belum diuji |
| MAN-08 | Pencarian dan penguncian tiket | Fungsi berjalan sesuai ketentuan aplikasi | Belum diuji |
| MAN-09 | Bahasa dan halaman error | Tampilan sesuai kondisi aplikasi | Belum diuji |

## 4. Rekapitulasi Hasil Pengujian

| Keterangan | Jumlah |
|---|---:|
| Total pengujian otomatis | 9 |
| Total pengujian manual | 9 |
| Pengujian berhasil | 0 |
| Pengujian gagal | 0 |
| Pengujian belum dijalankan | 18 |

## 5. Pencatatan Kendala

Catat setiap kendala atau bug yang ditemukan selama proses pengujian.

| No. | ID Pengujian | Deskripsi Kendala | Status Perbaikan |
|---|---|---|---|
| - | - | Belum ada laporan pengujian | - |

## 6. Referensi

- `test-plan.md` — Rencana dan skenario pengujian.
- `bug-report.md` — Dokumentasi laporan bug.
- `tests/Feature/` — Kumpulan pengujian otomatis aplikasi.
