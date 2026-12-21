# RPL-SI-PINJAM
# 🏛️ Sistem Informasi Peminjaman Fasilitas Berbasis Web (MVC)

## Deskripsi

**SI-PINJAM** merupakan aplikasi berbasis web yang dibangun menggunakan PHP Native dengan arsitektur **Model-View-Controller (MVC)**. Sistem ini digunakan untuk memfasilitasi proses katalog fasilitas, pengajuan peminjaman oleh pengguna, persetujuan/pengelolaan peminjaman dan data fasilitas oleh administrator, notifikasi, hingga pencetakan laporan dalam format PDF dan XLSX.

Sistem memiliki dua jenis pengguna, yaitu:

- **Pengguna / Peminjam**
- **Administrator (Admin)**

---

# Teknologi yang Digunakan

- PHP 8.x
- MySQL / MariaDB
- HTML5
- Bootstrap CSS & Custom CSS (`app.css`)
- JavaScript (`app.js`)
- Laragon / XAMPP
- MVC Architecture

---

# Struktur Folder

```text
SI-PINJAM
│
├── app
│   ├── Controllers
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   ├── BookingController.php
│   │   ├── DashboardController.php
│   │   ├── FacilityController.php
│   │   ├── NotificationController.php
│   │   └── ReportController.php
│   ├── Core
│   │   ├── App.php
│   │   ├── Database.php
│   │   ├── Helpers.php
│   │   ├── Mailer.php
│   │   ├── Notification.php
│   │   ├── PdfWriter.php
│   │   └── XlsxWriter.php
│   ├── Models
│   │   ├── Booking.php
│   │   ├── Facility.php
│   │   └── User.php
│   └── Views
│       ├── admin
│       ├── auth
│       ├── bookings
│       ├── dashboard
│       ├── errors
│       ├── facilities
│       ├── notifications
│       ├── partials
│       ├── reports
│       └── layout.php
│
├── config
│   ├── .htaccess
│   └── config.php
│
├── database
│   ├── .htaccess
│   └── si_pinjam.sql
│
├── docs
│   ├── ARSITEKTUR_DAN_ERD.md
│   ├── FIGMA_DESIGN_GUIDE.md
│   ├── PEMETAAN_SRS.md
│   ├── REFERENSI_RPL.md
│   └── SKENARIO_UJI.md
│
├── public
│   ├── assets
│   │   ├── css
│   │   ├── img
│   │   └── js
│   ├── design-preview.html
│   └── index.php
│
├── scripts
│   ├── .htaccess
│   ├── backup.php
│   ├── reminders.php
│   └── seed.php
│
├── storage
│   ├── backups
│   ├── logs
│   └── .htaccess
│
├── .htaccess
├── bootstrap.php
├── index.php
└── README.md
```

---

# Persyaratan

Sebelum menjalankan aplikasi, pastikan telah menginstal:

- Laragon atau XAMPP
- PHP 8.0 atau lebih baru
- MySQL / MariaDB
- Web Browser (Google Chrome, Microsoft Edge, Mozilla Firefox)

---

# Cara Menjalankan Project

## 1. Clone atau Extract Project

Letakkan folder `SI-PINJAM` ke dalam folder:

**Laragon**

```text
C:\laragon\www\
```

atau

**XAMPP**

```text
C:\xampp\htdocs\
```

---

## 2. Jalankan Web Server

Buka Laragon kemudian klik:

```
Start All
```

Pastikan:

- Apache aktif
- MySQL aktif

---

## 3. Import Database

1. Buka phpMyAdmin.
2. Buat database baru (misalnya `si_pinjam`).
3. Import file database yang tersedia di dalam folder proyek:

```text
database/si_pinjam.sql
```

*(Opsional)* Anda juga dapat menjalankan skrip seeder yang tersedia di `scripts/seed.php` untuk mengisi data awal sesuai kebutuhan.

---

## 4. Konfigurasi Database & Aplikasi

Pastikan file konfigurasi di:

```text
config/config.php
```

telah disesuaikan dengan kredensial MySQL lokal Anda (host, port, nama database, username, dan password).

---

## 5. Menjalankan Aplikasi

Buka browser kemudian akses:

```
[http://si-pinjam.test/public](http://si-pinjam.test/public)
```

atau

```
http://localhost/SI-PINJAM/public
```

*(Tersedia juga halaman `public/design-preview.html` untuk melihat pratinjau desain antarmuka.)*

---

# Hak Akses Pengguna

## 1. Pengguna / Peminjam

Pengguna dapat:

- Melakukan registrasi akun, login, lupa password, dan reset password.
- Melihat dashboard.
- Melihat daftar dan detail fasilitas.
- Mengajukan peminjaman fasilitas.
- Melihat daftar dan status peminjaman milik sendiri.
- Melihat notifikasi terkait aktivitas peminjaman.

---

## 2. Administrator (Admin)

Administrator dapat:

- Login ke sistem dan mengakses dashboard.
- Mengelola data fasilitas (lihat, tambah, dan ubah fasilitas).
- Mengelola pengajuan peminjaman fasilitas.
- Melihat notifikasi sistem.
- Melihat dan mengekspor laporan peminjaman (PDF & XLSX).

---

# Fitur Sistem

### Autentikasi & Akun
- Halaman splash (`splash.php`)
- Registrasi akun (`register.php`)
- Login (`login.php`)
- Lupa & reset password (`forgot.php`, `reset.php`)

### Pengguna / Peminjam
- Dashboard ringkasan (`dashboard/index.php`)
- Katalog dan detail fasilitas (`facilities/index.php`, `facilities/show.php`)
- Pengajuan peminjaman fasilitas (`bookings/create.php`)
- Riwayat dan daftar peminjaman (`bookings/index.php`)
- Pusat notifikasi (`notifications/index.php`)

### Administrator
- Manajemen fasilitas (`admin/facilities.php`, `admin/facility-form.php`)
- Manajemen peminjaman (`admin/bookings.php`)
- Laporan & ekspor dokumen (`reports/index.php`, didukung `PdfWriter.php` dan `XlsxWriter.php`)

### Utilitas & Pemeliharaan (Scripts)
- `scripts/seed.php` — pengisian data awal
- `scripts/reminders.php` — pengingat peminjaman
- `scripts/backup.php` — pencadangan data ke `storage/backups/`

---

# Keamanan & Proteksi Direktori

Sistem menerapkan beberapa mekanisme keamanan dasar melalui konfigurasi berkas proyek, antara lain:

- Proteksi akses langsung direktori sensitif menggunakan `.htaccess` pada folder `app/`, `config/`, `database/`, `scripts/`, dan `storage/`
- Autentikasi berbasis akun dan alur pemulihan kata sandi (`AuthController.php`)
- Validasi dan penanganan error terpusat (`views/errors/error.php`)
- Pencatatan log dan penyimpanan cadangan terpisah di `storage/logs/` dan `storage/backups/`

---

# Alur Singkat Penggunaan

1. Pengguna melakukan registrasi atau login ke aplikasi SI-PINJAM.
2. Pengguna melihat daftar fasilitas dan memilih fasilitas yang ingin dipinjam.
3. Pengguna mengisi formulir pengajuan peminjaman.
4. Sistem mencatat pengajuan dan mengirimkan notifikasi.
5. Admin memeriksa dan mengelola pengajuan peminjaman melalui halaman admin.
6. Pengguna memantau status peminjaman dan notifikasi melalui dashboard.
7. Admin dapat memantau dan mencetak laporan peminjaman dalam format PDF maupun XLSX.

---

# Dokumentasi Tambahan

Project ini dilengkapi dengan dokumentasi rekayasa perangkat lunak di dalam folder `docs/`:

- `docs/ARSITEKTUR_DAN_ERD.md` — Arsitektur sistem dan Entity Relationship Diagram (ERD)
- `docs/PEMETAAN_SRS.md` — Pemetaan Software Requirements Specification (SRS)
- `docs/REFERENSI_RPL.md` — Referensi Rekayasa Perangkat Lunak
- `docs/SKENARIO_UJI.md` — Skenario pengujian sistem
- `docs/FIGMA_DESIGN_GUIDE.md` — Panduan desain antarmuka

---

# Lisensi

Project ini dibuat untuk keperluan akademik, tugas akhir, kerja praktik, atau pembelajaran pengembangan aplikasi web berbasis PHP Native dengan arsitektur MVC.
```
