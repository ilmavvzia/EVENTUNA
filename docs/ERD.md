# Entity Relationship Diagram (ERD) EVENTUNA

ERD ini menggambarkan struktur database utama EVENTUNA
berdasarkan migration Laravel.

```mermaid
erDiagram
    ROLES ||--o{ USERS : memiliki
    MASTER_FAKULTAS o|--o{ USERS : menaungi
    MASTER_JENIS_ORMAWA o|--o{ USERS : mengelompokkan

    USERS ||--o{ EVENTS : membuat
    USERS o|--o{ EVENTS : menyetujui

    MASTER_KATEGORI_EVENT ||--o{ EVENTS : mengategorikan
    MASTER_BENEFIT_SKP ||--o{ EVENTS : memberikan

    EVENTS ||--o{ EVENT_RUNDOWNS : memiliki

    MASTER_KATEGORI_EVENT ||--o{ MASTER_PAKET_EVENTS : digunakan
    MASTER_BENEFIT_SKP ||--o{ MASTER_PAKET_EVENTS : digunakan
    MASTER_FAKULTAS ||--o{ MASTER_PAKET_EVENTS : digunakan
    MASTER_JENIS_ORMAWA ||--o{ MASTER_PAKET_EVENTS : digunakan

    ROLES {
        bigint id PK
        string name UK
        string label
    }

    USERS {
        bigint id PK
        bigint role_id FK
        bigint fakultas_id FK
        bigint jenis_ormawa_id FK
        string name
        string email UK
        string password
        string status_akun
        text deskripsi_singkat
        string logo_path
        string sk_kepengurusan_path
    }

    MASTER_FAKULTAS {
        bigint id PK
        string kode_fakultas UK
        string nama_fakultas
    }

    MASTER_JENIS_ORMAWA {
        bigint id PK
        string nama_jenis UK
        text deskripsi
    }

    MASTER_KATEGORI_EVENT {
        bigint id PK
        string nama_kategori UK
        string warna_badge
    }

    MASTER_BENEFIT_SKP {
        bigint id PK
        string nama_benefit
        integer bobot_poin
    }

    MASTER_PAKET_EVENTS {
        bigint id PK
        string nama_kegiatan
        bigint kategori_id FK
        bigint benefit_skp_id FK
        bigint fakultas_id FK
        bigint jenis_ormawa_id FK
    }

    EVENTS {
        bigint id PK
        bigint user_id FK
        bigint kategori_id FK
        bigint benefit_skp_id FK
        bigint approved_by FK
        string judul_event
        string slug UK
        text deskripsi
        date tanggal_mulai
        date tanggal_selesai
        string lokasi_atau_platform
        string link_pendaftaran
        string poster_path
        string status_publikasi
        string status_approval
        text catatan_penolakan
        timestamp waktu_keputusan
    }

    EVENT_RUNDOWNS {
        bigint id PK
        bigint event_id FK
        time waktu_mulai
        time waktu_selesai
        string nama_sesi
        string pemateri_atau_pic
    }
```

## Keterangan

- PK: Primary Key.
- FK: Foreign Key.
- UK: Unique Key.
- Relasi `1:N` menunjukkan satu data dapat berhubungan dengan banyak data.
- Kolom FK yang nullable memungkinkan data terkait tidak selalu diisi.
- `approved_by` mengacu ke `users.id` sebagai admin yang menyetujui event.
