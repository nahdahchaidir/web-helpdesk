# Dokumentasi Database

Database: **SQLite** (`database/database.sqlite`), dikelola lewat migration Laravel.

## ERD

```mermaid
erDiagram
    USERS ||--o{ TICKETS : "membuat"
    USERS ||--o{ REPLIES : "menulis"
    CATEGORIES ||--o{ TICKETS : "mengelompokkan"
    STATUSES ||--o{ TICKETS : "menandai"
    TICKETS ||--o{ REPLIES : "memiliki"

    USERS {
        bigint id PK
        string name
        string email UK
        string role "pelapor | petugas, default pelapor"
        timestamp email_verified_at "nullable"
        string password
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }
    CATEGORIES {
        bigint id PK
        string name UK
        timestamp created_at
        timestamp updated_at
    }
    STATUSES {
        bigint id PK
        string name UK
        string color "default slate"
    }
    TICKETS {
        bigint id PK
        string code UK "TKT-yymmdd-XXXX"
        bigint user_id FK
        bigint category_id FK
        bigint status_id FK
        string subject "maks 120 (validasi)"
        text description "min 10 (validasi)"
        string priority "rendah | sedang | tinggi, default sedang"
        timestamp created_at
        timestamp updated_at
    }
    REPLIES {
        bigint id PK
        bigint ticket_id FK
        bigint user_id FK
        text body "maks 2000 (validasi)"
        timestamp created_at
        timestamp updated_at
    }
```

Tabel bawaan Laravel (`password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`) tidak digambarkan karena tidak berelasi dengan data helpdesk.

## Kamus data

### `users`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK, auto increment |
| name | varchar(255) | wajib |
| email | varchar(255) | wajib, **unik** |
| role | varchar(255) | `pelapor` (default) atau `petugas`. Registrasi selalu menghasilkan `pelapor`; akun petugas dibuat lewat seeder/database |
| password | varchar(255) | hash bcrypt |

### `categories`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| name | varchar(255) | wajib, **unik**, maks 60 karakter (validasi form) |

### `statuses` (data referensi)
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| name | varchar(255) | **unik** |
| color | varchar(255) | warna badge Tailwind, default `slate` |

Isi tetap, diisi oleh migration `2026_01_02_000000_seed_ticket_statuses`:

| id | name | color |
|---|---|---|
| 1 | Baru | blue |
| 2 | Diproses | amber |
| 3 | Selesai | green |
| 4 | Ditutup | slate |

Tiket baru selalu mendapat status **Baru**, jadi status wajib ada sebelum aplikasi dipakai. Karena itu status diisi lewat migration, bukan hanya oleh seeder demo.

### `tickets`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| code | varchar(255) | **unik**, dibuat otomatis: `TKT-` + tanggal `yymmdd` + 4 karakter acak |
| user_id | bigint | FK → `users.id`, **ON DELETE CASCADE** |
| category_id | bigint | FK → `categories.id`, **RESTRICT** (kategori yang dipakai tidak bisa dihapus) |
| status_id | bigint | FK → `statuses.id`, **RESTRICT** |
| subject | varchar(255) | wajib, maks 120 karakter (validasi) |
| description | text | wajib, min 10 karakter (validasi) |
| priority | varchar(255) | `rendah`, `sedang` (default), `tinggi` |

### `replies`
| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| ticket_id | bigint | FK → `tickets.id`, **ON DELETE CASCADE** |
| user_id | bigint | FK → `users.id`, **ON DELETE CASCADE** |
| body | text | wajib, maks 2000 karakter (validasi) |

## Index

| Tabel | Index | Dipakai oleh |
|---|---|---|
| tickets | `code` (unique) | pencarian kode tiket, cegah kode ganda |
| tickets | `(user_id, created_at)` | daftar tiket & dashboard pelapor (`WHERE user_id = ? ORDER BY created_at DESC`) |
| tickets | `status_id` | filter status, hitungan dashboard per status |
| tickets | `category_id` | filter kategori, cek kategori dipakai sebelum dihapus |
| tickets | `created_at` | daftar tiket & dashboard petugas (urut terbaru) |
| replies | `(ticket_id, created_at)` | tanggapan per tiket, urut terlama |
| replies | `user_id` | cascade delete saat user dihapus |
| statuses | `name` (unique) | lookup status "Baru", cegah status ganda |
| categories | `name` (unique) | cegah kategori ganda |
| users | `email` (unique) | login |

SQLite tidak otomatis membuat index untuk kolom foreign key, sehingga index di atas ditambahkan lewat migration `2026_01_03_000000_add_indexes_to_helpdesk_tables`.

## Urutan migration

1. `0001_01_01_000000_create_users_table`: users, password reset, sessions (bawaan Laravel)
2. `0001_01_01_000001_create_cache_table`, `0001_01_01_000002_create_jobs_table` (bawaan Laravel)
3. `2026_01_01_000000_create_helpdesk_tables`: kolom `role`, tabel categories, statuses, tickets, replies
4. `2026_01_02_000000_seed_ticket_statuses`: isi 4 status standar
5. `2026_01_03_000000_add_indexes_to_helpdesk_tables`: index query + unique `statuses.name`

## Seeder & factory

- `DatabaseSeeder`: data demo, yaitu 5 kategori, 1 petugas, 3 pelapor, 12 tiket (3 per status), dan 9 tanggapan. Akun demo ada di README utama.
- Factory untuk pengujian: `UserFactory` (state `petugas()`), `CategoryFactory`, `StatusFactory`, `TicketFactory` (state `withStatus('Selesai')`), `ReplyFactory`.

```bash
php artisan migrate              # struktur + status standar
php artisan db:seed              # data demo
php artisan migrate:fresh --seed # reset total (MENGHAPUS semua data lokal)
```
