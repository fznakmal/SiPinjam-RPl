# Model Desain SI-PINJAM

## Arsitektur sederhana MVC

```mermaid
flowchart LR
  A[Browser laptop / tablet / HP] --> B[public/index.php Router]
  B --> C[Controllers: Auth, Facility, Booking, Admin, Report]
  C --> D[Models: User, Facility, Booking]
  D --> E[(MySQL / MariaDB)]
  C --> F[Views + Bootstrap + CSS Responsif]
  F --> A
  C --> G[Notifikasi / PDF / XLSX]
```

## Model ERD

```mermaid
erDiagram
  USERS ||--o{ BOOKINGS : mengajukan
  USERS ||--o{ NOTIFICATIONS : menerima
  FACILITIES ||--o{ BOOKINGS : dipinjam
  BOOKINGS |o--o{ NOTIFICATIONS : memicu
  USERS |o--o{ BOOKINGS : memverifikasi
  USERS {
    bigint id PK
    varchar name
    varchar email UK
    varchar identifier UK
    enum role
    varchar password_hash
    datetime email_verified_at
  }
  FACILITIES {
    bigint id PK
    varchar code UK
    varchar name
    enum category
    varchar location
    int capacity
    int unit_total
    enum status
  }
  BOOKINGS {
    bigint id PK
    bigint user_id FK
    bigint facility_id FK
    datetime start_at
    datetime end_at
    int quantity
    varchar purpose
    varchar pic_name
    enum status
    bigint reviewed_by FK
    varchar admin_note
  }
  NOTIFICATIONS {
    bigint id PK
    bigint user_id FK
    bigint booking_id FK
    varchar title
    text message
    datetime read_at
  }
```

## Alur persetujuan

```mermaid
flowchart TD
  A[Mahasiswa/Dosen login] --> B[Pilih fasilitas]
  B --> C[Isi jadwal, unit, dan keperluan]
  C --> D{Validasi jadwal dan sisa unit}
  D -->|Tidak| B
  D -->|Ya| E[Pengajuan: Menunggu]
  E --> F[Admin meninjau]
  F --> G{Keputusan admin}
  G -->|Tolak| H[Status Ditolak + alasan + notifikasi]
  G -->|Setujui| I{Cek ulang overlap + row lock}
  I -->|Konflik| F
  I -->|Tersedia| J[Status Disetujui + notifikasi]
  J --> K[Pengembalian / tandai selesai oleh admin]
```
