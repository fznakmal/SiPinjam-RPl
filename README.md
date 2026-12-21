# SI-PINJAM — Sistem Peminjaman Fasilitas Kampus

Aplikasi web peminjaman fasilitas Universitas Indraprasta PGRI, disusun berdasarkan `rpl.md` (dokumen SRS tugas Rekayasa Perangkat Lunak, 2026).

**Stack sesuai dokumen RPL:** PHP 8.1+ Native MVC, MySQL/MariaDB, PDO, Apache/XAMPP, Bootstrap 5.3.6 (CSS sudah dibundel untuk penggunaan offline), custom responsive CSS & JavaScript.

## 1. Instalasi di Windows / XAMPP (paling mudah)

1. Install XAMPP yang mempunyai **PHP 8.1+** dan **MySQL/MariaDB**.
2. Ekstrak folder `SI-PINJAM` ke `C:\xampp\htdocs\si-pinjam` (ganti nama folder menjadi `si-pinjam`, huruf kecil).
3. Buka XAMPP Control Panel. Jalankan **Apache** dan **MySQL**.
4. Akses `http://localhost/phpmyadmin` → tab **Import** → pilih `C:\xampp\htdocs\si-pinjam\database\si_pinjam.sql` → **Go**. File SQL otomatis membuat database `si_pinjam` dan tabelnya.
5. Periksa `config/config.php`:
   - `base_url`: `http://localhost/si-pinjam/public`
   - `db.name`: `si_pinjam`
   - `db.user`: `root` (default XAMPP)
   - `db.pass`: kosong (default XAMPP; sesuaikan jika ada password)
6. Buat akun demo dan 10 fasilitas awal melalui **Command Prompt**:

   ```bat
   cd C:\xampp\htdocs\si-pinjam
   C:\xampp\php\php.exe scripts\seed.php
   ```

7. Buka `http://localhost/si-pinjam/public/` (halaman splash) atau `http://localhost/si-pinjam/public/index.php?r=login`.
8. Untuk melihat desain **tanpa koneksi database**, buka `http://localhost/si-pinjam/public/design-preview.html`. Ubah lebar browser untuk memeriksa versi laptop/tablet/HP.

### Login akun demo (hanya pengujian lokal)

| Role | Email | Password |
|---|---|---|
| Admin Sarpras | `admin@sipinjam.test` | `Admin123!` |
| Mahasiswa | `mahasiswa@sipinjam.test` | `Demo12345!` |
| Dosen | `dosen@sipinjam.test` | `Demo12345!` |

> **Jangan gunakan akun demo saat hosting publik.** Ganti/hapus akun demo, gunakan password kuat dan `APP_ENV=production`.

## 2. Fitur siap dicoba

**Mahasiswa/dosen:** daftar akun + verifikasi email, masuk/keluar, lupa password, dashboard, katalog & filter fasilitas, detail fasilitas, cek ketersediaan saat memilih tanggal/jam, ajukan peminjaman (unit/jadwal/keperluan/PJ), lihat riwayat dan status, notifikasi di aplikasi.

**Admin Sarpras:** dashboard ringkasan, verifikasi dan catatan persetujuan/penolakan, pencegahan bentrok jadwal saat approval, tandai selesai, tambah/edit/nonaktif fasilitas, laporan/filter per tanggal & fasilitas, ekspor **PDF** dan **Excel XLSX**, notifikasi pengajuan dan pengingat setelah 3 hari.

**Aturan:** satu **unit fisik** tidak boleh dipakai dua peminjam dalam waktu bersamaan. Untuk inventaris multi-unit, sistem menghitung jumlah unit yang sudah disetujui di rentang waktu tumpang tindih. Pengajuan berstatus *menunggu* tidak mengunci unit; keputusan admin memvalidasi ulang secara transaksional (`SELECT ... FOR UPDATE`).

**Tidak termasuk scope tahap ini:** penghubung SIAKAD, WhatsApp, pembatalan mandiri (belum ditetapkan dalam SRS), koneksi SMTP berautentikasi. Pengiriman email `production` memakai `mail()` bawaan PHP yang perlu diaktifkan/diatur hosting.

## 3. Uji alur singkat (dengan 2 browser)

1. Login mahasiswa → **Katalog Fasilitas** → **Detail** → **Ajukan Peminjaman**.
2. Pilih waktu mulai dan selesai di masa depan; sistem menampilkan ketersediaan. Isi jumlah unit, PJ, dan keperluan → **Kirim Pengajuan**.
3. Login admin di browser lain → **Verifikasi** → lihat pengajuan → **Setujui** atau **Tolak** (penolakan wajib alasan).
4. Login mahasiswa → **Peminjaman Saya** / **Notifikasi** untuk melihat keputusan.
5. Admin buka **Laporan**, filter tanggal atau fasilitas, lalu unduh PDF/XLSX.
6. Coba buat dua pengajuan untuk **ruang** dan waktu yang sama: hanya satu yang dapat disetujui. Untuk proyektor tersedia lebih dari satu unit, total reservasi yang disetujui tidak boleh melebihi total stok.

## 4. Email verifikasi / reset password

- Pada `environment = local`, email **tidak dikirim ke Internet**. Pesan disimpan ke `storage/logs/mail.log`, dan link uji ditampilkan di halaman login. Cocok untuk demonstrasi di kelas.
- Pada `environment = production`, aplikasi mencoba PHP `mail()`. Atur email transport hosting agar email terkirim (untuk hosting yang tidak mendukung `mail()`, integrasikan provider/SMTP sendiri). Kegagalan pengiriman perlu dicek oleh admin.
- Link verifikasi berumur 24 jam; token reset password berumur 1 jam; token yang disimpan di DB di-*hash* SHA-256.

## 5. Otomasi pengingat dan backup (NFR)

Berikut program CLI yang **disediakan**, tetapi **tidak terjadwal otomatis** sampai diaktifkan di scheduler OS:

```bat
C:\xampp\php\php.exe C:\xampp\htdocs\si-pinjam\scripts\reminders.php
C:\xampp\php\php.exe C:\xampp\htdocs\si-pinjam\scripts\backup.php
```

Atur **Windows Task Scheduler** agar keduanya dijalankan sekali sehari (misalnya jam 08.00 WIB). Di Linux/hosting yang mendukung Cron, set tugas serupa. Peringatan permintaan >3 hari juga otomatis terlihat dalam dashboard/halaman verifikasi admin tanpa cron. Backup SQL tersimpan di `storage/backups/` (bukan folder publik).

## 6. Responsif / design system / Figma

- **Laptop 1440×900:** sidebar tetap 258px, grid statistik 4 kolom, fasilitas 3 kolom.
- **Tablet 834×1112:** navigasi sidebar dapat dibuka melalui hamburger, statistik 2 kolom, fasilitas 2 kolom.
- **HP 390×844:** layar 1 kolom, sidebar overlay + bottom navigation untuk peminjam, formulir 1 kolom, tabel dapat digeser horizontal.
- Styling: `public/assets/css/app.css`; Bootstrap lokal: `public/assets/css/bootstrap.min.css`.
- Lihat `docs/FIGMA_DESIGN_GUIDE.md` untuk token warna, komponen, frame Figma, dan daftar layar. `public/design-preview.html` adalah **pratinjau HTML responsif**, bukan file `.fig` native.

## 7. Struktur folder

```text
SI-PINJAM/
├── app/
│   ├── Controllers/          # Auth, Dashboard, Facilities, Booking, Admin, Report, Notification
│   ├── Core/                 # DB PDO, session/CSRF, email, PDF, XLSX
│   ├── Models/               # User, Facility, Booking
│   └── Views/                # Tampilan PHP responsif
├── config/config.php         # Pengaturan URL + koneksi DB
├── database/si_pinjam.sql    # Skema MySQL
├── docs/                     # Panduan Figma, pengujian, pemetaan SRS
├── public/                   # Document root ideal Apache
│   ├── assets/css/bootstrap.min.css
│   ├── assets/css/app.css
│   ├── assets/js/app.js
│   ├── design-preview.html   # UI demo tanpa DB
│   └── index.php             # Router aplikasi
├── scripts/                  # Seed demo, reminder, backup (CLI)
├── storage/                  # Log email lokal & backup privat
├── bootstrap.php             # Autoloader
└── index.php                 # Redirect ke /public/
```

## 8. Keamanan dan batas uji

- Hash password menggunakan `password_hash`; query SQL menggunakan PDO prepared statements; role & CSRF diperiksa di server, plus session `HttpOnly`/`SameSite`.
- Endpoint admin tidak bisa diakses oleh mahasiswa/dosen; autentikasi dan ketersediaan diverifikasi ulang di backend.
- Untuk publik, atur document root ke folder `public/`, gunakan HTTPS, jangan publikasikan backup, batasi akun demo, dan tambahkan monitoring serta SMTP production.
- Target performa SRS (maksimum 3 detik, 50 pengguna bersamaan) **belum dibuktikan dengan load test** dan perlu diuji pada server deployment.
- Unit test/HTTP test penuh perlu MySQL aktif. File PHP dan pembangkit ekspor telah diperiksa secara lokal, tetapi aplikasi belum diklaim teruji end-to-end pada instalasi XAMPP-mu.

**Hak penggunaan Bootstrap:** stylesheet Bootstrap 5.3.6 berlisensi MIT. Copyright Bootstrap Authors. https://github.com/twbs/bootstrap/blob/main/LICENSE
