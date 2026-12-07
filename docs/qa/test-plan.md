# Test Plan: Helpdesk Pengaduan Layanan

## 1. Ruang lingkup

| Area        | Diuji                                                                                                     |
| ----------- | --------------------------------------------------------------------------------------------------------- |
| Autentikasi | registrasi, login, logout, reset & ubah password, verifikasi email                                        |
| Tiket       | buat khusus pelapor, lihat, ubah, hapus, pencarian, filter status/kategori/tanggal, paginasi, ubah status |
| Tanggapan   | kirim, tampil, hapus, validasi, escape HTML, inbox petugas                                                |
| Kategori    | lihat, tambah, ubah nama, hapus (dengan aturan dipakai tiket)                                             |
| Dashboard   | ringkasan jumlah per status, tiket terbaru                                                                |
| Profil      | lihat dan ubah informasi akun untuk kedua role                                                            |
| Hak akses   | pemisahan pelapor dan petugas di semua fitur di atas                                                      |
| Database    | struktur tabel, constraint, index, foreign key, migration, seeder                                         |

Di luar ruang lingkup: penghapusan akun (akan menghapus tiket dan tanggapan terkait), notifikasi, unggah bukti, uji beban, dan uji lintas browser otomatis.

## 2. Peran pengguna

| Peran   | Hak                                                                                                                      |
| ------- | ------------------------------------------------------------------------------------------------------------------------ |
| Tamu    | hanya halaman login, registrasi, lupa password                                                                           |
| Pelapor | membuat tiket; melihat, mengubah, menghapus, dan menanggapi **tiket miliknya sendiri**; mengelola profil                 |
| Petugas | semua tiket, inbox tanggapan, ubah status, hapus tanggapan, kelola kategori, mengelola profil; tidak dapat membuat tiket |

## 3. Cara menjalankan

```bash
php artisan test                         # semua test
php artisan test --filter=TicketTest     # satu kelas
php artisan test tests/Feature/Database  # hanya test database
```

Test memakai SQLite in-memory (`phpunit.xml`), jadi **tidak menyentuh** `database/database.sqlite`.

## 4. Kasus uji otomatis

### Database (`tests/Feature/Database`)

| ID    | Kasus                                                           | Test                                                                                                                                   |
| ----- | --------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| DB-01 | Semua tabel helpdesk punya kolom yang diharapkan                | `SchemaTest::test_helpdesk_tables_have_expected_columns`                                                                               |
| DB-02 | Nilai default: role `pelapor`, color `slate`, priority `sedang` | `SchemaTest::test_default_values`                                                                                                      |
| DB-03 | Migration mengisi 4 status standar                              | `SchemaTest::test_ticket_statuses_are_seeded_by_migration`                                                                             |
| DB-04 | Index query tersedia                                            | `SchemaTest::test_query_indexes_exist`                                                                                                 |
| DB-05 | Unique: email, nama kategori, nama status, kode tiket           | `SchemaTest::test_unique_constraints`, `test_ticket_code_must_be_unique`, `test_status_name_must_be_unique`                            |
| DB-06 | Relasi Eloquent antar model                                     | `RelationshipTest::test_ticket_relations`                                                                                              |
| DB-07 | Tanggapan urut dari yang terlama                                | `RelationshipTest::test_replies_are_ordered_oldest_first`                                                                              |
| DB-08 | Hapus tiket ikut menghapus tanggapan                            | `RelationshipTest::test_deleting_ticket_cascades_to_replies`                                                                           |
| DB-09 | Hapus user ikut menghapus tiket & tanggapannya                  | `RelationshipTest::test_deleting_user_cascades_to_their_tickets_and_replies`                                                           |
| DB-10 | Kategori/status yang dipakai tidak bisa dihapus (FK)            | `RelationshipTest::test_category_in_use_cannot_be_deleted_at_database_level`, `test_status_in_use_cannot_be_deleted_at_database_level` |
| DB-11 | FK ke data yang tidak ada ditolak                               | `RelationshipTest::test_ticket_requires_existing_foreign_keys`                                                                         |
| DB-12 | Seeder demo menghasilkan data yang benar tanpa status ganda     | `SeederTest::test_demo_seeder_creates_expected_data`                                                                                   |
| DB-13 | Akun demo bisa login                                            | `SeederTest::test_demo_accounts_can_log_in`                                                                                            |

### Tiket (`tests/Feature/TicketTest.php`)

| ID    | Kasus                                                                       | Test                                                         |
| ----- | --------------------------------------------------------------------------- | ------------------------------------------------------------ |
| TK-01 | Tamu diarahkan ke login                                                     | `test_guest_is_redirected_to_login`                          |
| TK-02 | Halaman daftar, buat, detail, edit tampil                                   | `test_ticket_pages_render`                                   |
| TK-03 | Pelapor membuat tiket: status Baru, kode `TKT-yymmdd-XXXX`, pemilik benar   | `test_pelapor_can_create_ticket`                             |
| TK-04 | `user_id`, `status_id`, `code` dari request diabaikan                       | `test_user_id_and_status_from_request_are_ignored_on_create` |
| TK-05 | Validasi: wajib, judul ≤ 120, deskripsi ≥ 10, kategori ada, prioritas valid | `test_create_validation`                                     |
| TK-06 | Pelapor mengubah tiket sendiri                                              | `test_pelapor_can_update_own_ticket`                         |
| TK-07 | Pelapor tidak bisa mengubah status                                          | `test_pelapor_cannot_change_status`                          |
| TK-08 | Petugas mengubah status lewat form detail                                   | `test_petugas_can_change_status`                             |
| TK-09 | Status yang tidak ada ditolak                                               | `test_petugas_cannot_set_unknown_status`                     |
| TK-10 | Pelapor menghapus tiket sendiri                                             | `test_pelapor_can_delete_own_ticket`                         |
| TK-11 | Cari berdasarkan judul & kode                                               | `test_search_by_subject_and_code`                            |
| TK-12 | Filter status & kategori                                                    | `test_filter_by_status_and_category`                         |
| TK-13 | Paginasi 10 per halaman                                                     | `test_index_is_paginated_by_ten`                             |
| TK-14 | Petugas tidak dapat membuka atau mengirim form tiket                        | `test_petugas_cannot_access_ticket_creation`                 |
| TK-15 | Petugas mencari berdasarkan nama pelapor                                    | `test_petugas_can_search_tickets_by_reporter_name`           |
| TK-16 | Petugas memfilter berdasarkan tanggal pembuatan                             | `test_petugas_can_filter_tickets_by_creation_date`           |

### Hak akses (`tests/Feature/AuthorizationTest.php`)

| ID    | Kasus                                                                                          | Test                                                                     |
| ----- | ---------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------ |
| HA-01 | Pelapor hanya melihat tiket sendiri di daftar                                                  | `test_pelapor_only_sees_own_tickets_in_list`                             |
| HA-02 | Petugas melihat semua tiket                                                                    | `test_petugas_sees_all_tickets`                                          |
| HA-03 | Pelapor mendapat 403 untuk lihat/edit/ubah/hapus/tanggapi tiket orang lain                     | `test_pelapor_cannot_access_other_users_ticket`                          |
| HA-04 | Petugas bisa membuka, mengedit, menghapus tiket siapa pun                                      | `test_petugas_can_access_any_ticket`                                     |
| HA-05 | Pelapor mendapat 403 di semua aksi kategori                                                    | `test_pelapor_cannot_manage_categories`                                  |
| HA-06 | Pelapor tidak bisa menghapus tanggapan                                                         | `test_pelapor_cannot_delete_replies`                                     |
| HA-07 | Tiket yang tidak ada → 404                                                                     | `test_nonexistent_ticket_returns_404`                                    |
| HA-08 | Registrasi dengan `role=petugas` tetap jadi pelapor                                            | `Auth\RegistrationTest::test_new_users_are_always_registered_as_pelapor` |
| HA-09 | Menu sesuai role: pelapor punya buat pengaduan; petugas punya semua tiket, tanggapan, kategori | `test_navigation_shows_only_features_for_the_current_role`               |

### Tanggapan (`tests/Feature/ReplyTest.php`)

| ID    | Kasus                                                                       | Test                                                                 |
| ----- | --------------------------------------------------------------------------- | -------------------------------------------------------------------- |
| TG-01 | Pelapor menanggapi tiket sendiri                                            | `test_pelapor_can_reply_to_own_ticket`                               |
| TG-02 | Petugas menanggapi tiket siapa pun                                          | `test_petugas_can_reply_to_any_ticket`                               |
| TG-03 | Tanggapan tampil dengan label "(Petugas)"                                   | `test_reply_appears_on_ticket_page`                                  |
| TG-04 | Validasi: wajib, ≤ 2000 karakter                                            | `test_reply_validation`                                              |
| TG-05 | Isi HTML di-escape (anti XSS)                                               | `test_reply_body_is_escaped`                                         |
| TG-06 | Petugas menghapus tanggapan                                                 | `test_petugas_can_delete_reply`                                      |
| TG-07 | Inbox petugas menampilkan tiket baru dan balasan pelapor yang belum dijawab | `test_petugas_reply_inbox_shows_new_and_unanswered_reporter_replies` |
| TG-08 | Pelapor tidak dapat membuka inbox petugas                                   | `test_pelapor_cannot_view_staff_reply_inbox`                         |

### Kategori (`tests/Feature/CategoryTest.php`)

| ID    | Kasus                                                          | Test                                               |
| ----- | -------------------------------------------------------------- | -------------------------------------------------- |
| KT-01 | Petugas melihat daftar kategori                                | `test_petugas_can_view_categories`                 |
| KT-02 | Petugas menambah kategori                                      | `test_petugas_can_create_category`                 |
| KT-03 | Validasi: wajib, unik, ≤ 60 karakter                           | `test_category_name_is_required_unique_and_max_60` |
| KT-04 | Ubah nama (nama sama tidak dianggap duplikat)                  | `test_petugas_can_rename_category`                 |
| KT-05 | Tidak bisa ganti ke nama yang sudah ada                        | `test_cannot_rename_to_existing_name`              |
| KT-06 | Hapus kategori yang tidak dipakai                              | `test_petugas_can_delete_unused_category`          |
| KT-07 | Kategori yang dipakai tiket tidak terhapus, muncul pesan error | `test_category_in_use_is_not_deleted`              |

### Dashboard (`tests/Feature/DashboardTest.php`)

| ID    | Kasus                                                 | Test                                             |
| ----- | ----------------------------------------------------- | ------------------------------------------------ |
| DS-01 | Tamu diarahkan ke login                               | `test_guest_is_redirected_to_login`              |
| DS-02 | Pelapor: jumlah per status hanya dari tiket sendiri   | `test_pelapor_dashboard_counts_only_own_tickets` |
| DS-03 | Petugas: jumlah semua tiket, maksimal 6 tiket terbaru | `test_petugas_dashboard_counts_all_tickets`      |

### Profil (`tests/Feature/ProfileTest.php`)

| ID    | Kasus                                          | Test                                                                        |
| ----- | ---------------------------------------------- | --------------------------------------------------------------------------- |
| PF-01 | Tamu diarahkan ke login                        | `test_guest_is_redirected_from_profile`                                     |
| PF-02 | Pelapor melihat dan memperbarui profil         | `test_profile_page_is_displayed`, `test_profile_information_can_be_updated` |
| PF-03 | Petugas memperbarui profil tanpa mengubah role | `test_petugas_can_update_their_profile_without_changing_their_role`         |
| PF-04 | Akun tidak dapat dihapus dari aplikasi         | `test_account_cannot_be_deleted_from_the_application`                       |

### Penguncian tiket dan pencarian (`tests/Feature/TicketLockTest.php`)

| ID    | Kasus                                                                                                              | Test                                                      |
| ----- | ------------------------------------------------------------------------------------------------------------------ | --------------------------------------------------------- |
| KC-01 | Pelapor dapat mengubah tiket berstatus Baru                                                                        | `test_pelapor_can_modify_ticket_while_status_is_baru`     |
| KC-02 | Pelapor mendapat 403 saat mengubah/menghapus tiket Diproses, Selesai, atau Ditutup; tombol Edit/Hapus tidak tampil | `test_pelapor_cannot_modify_ticket_after_it_is_handled`   |
| KC-03 | Pelapor tetap dapat menanggapi tiket yang sudah ditangani                                                          | `test_pelapor_can_still_reply_to_handled_ticket`          |
| KC-04 | Petugas dapat mengubah dan menghapus tiket apa pun                                                                 | `test_petugas_can_modify_any_ticket_regardless_of_status` |
| KC-05 | Kunci mengikuti perubahan status                                                                                   | `test_status_lock_follows_status_changes`                 |
| KC-06 | Kode tiket dibuat ulang bila sudah dipakai                                                                         | `test_generated_ticket_code_skips_codes_already_in_use`   |
| KC-07 | `%` dan `_` di pencarian dianggap teks biasa                                                                       | `test_search_treats_percent_and_underscore_as_plain_text` |

### Bahasa dan halaman error (`tests/Feature/LocalizationTest.php`)

| ID    | Kasus                                           | Test                                         |
| ----- | ----------------------------------------------- | -------------------------------------------- |
| LO-01 | Bahasa aplikasi `id` dan nama aplikasi Helpdesk | `test_app_uses_indonesian_and_helpdesk_name` |
| LO-02 | Pesan validasi berbahasa Indonesia              | `test_validation_messages_are_in_indonesian` |
| LO-03 | Pesan login gagal berbahasa Indonesia           | `test_failed_login_message_is_in_indonesian` |
| LO-04 | Keterangan waktu "1 hari yang lalu"             | `test_relative_time_is_in_indonesian`        |
| LO-05 | Halaman lupa kata sandi berbahasa Indonesia     | `test_forgot_password_page_is_in_indonesian` |
| LO-06 | Halaman 403 dan 404 berbahasa Indonesia         | `test_error_pages_are_in_indonesian`         |

## 5. Kasus uji manual (tampilan)

Dijalankan di browser dengan data demo (`php artisan migrate:fresh --seed`).

| ID   | Langkah                                                                   | Hasil yang diharapkan                                                     | Hasil |
| ---- | ------------------------------------------------------------------------- | ------------------------------------------------------------------------- | ----- |
| M-01 | Login sebagai `user@contoh.test`, buka Dashboard                          | Kartu jumlah per status tampil, klik kartu membuka daftar tiket terfilter | ☐     |
| M-02 | Buat tiket tanpa mengisi apa pun                                          | Pesan error muncul di bawah setiap field, isian lama tidak hilang         | ☐     |
| M-03 | Klik "Hapus" pada tiket berstatus Baru                                    | Muncul dialog konfirmasi; "Batal" tidak menghapus                         | ☐     |
| M-04 | Login petugas, ubah status tiket di halaman detail                        | Badge status berubah warna, pesan "Tiket diperbarui." tampil              | ☐     |
| M-05 | Login petugas, hapus kategori yang masih dipakai                          | Pesan "Kategori masih dipakai tiket." tampil                              | ☐     |
| M-06 | Buka aplikasi di lebar layar ponsel (≈ 375 px)                            | Menu, tabel tiket, dan form tetap terbaca tanpa scroll horizontal         | ☐     |
| M-07 | Daftar tiket dengan > 10 tiket, pindah ke halaman 2 sambil memakai filter | Filter tetap terbawa di halaman 2                                         | ☐     |
| M-08 | Logout lalu tekan tombol Back di browser                                  | Halaman yang butuh login tidak bisa dipakai lagi                          | ☐     |

## 6. Hasil terakhir

| Tanggal                     | Total | Lulus | Dilewati                           | Gagal |
| --------------------------- | ----- | ----- | ---------------------------------- | ----- |
| 30 Nov 2026                 | 86    | 84    | 2 (penghapusan akun dinonaktifkan) | 0     |
| 30 Nov 2026 (penyempurnaan) | 98    | 98    | 0                                  | 0     |

Selain itu, test diuji balik dengan sengaja merusak kode aplikasi (filter tiket pelapor, cek pemilik tiket, aturan ubah status, migration status, cek kategori dipakai, kunci tiket, escape pencarian, bahasa aplikasi). Setiap kerusakan membuat test terkait gagal, jadi test benar-benar menjaga perilaku tersebut.
