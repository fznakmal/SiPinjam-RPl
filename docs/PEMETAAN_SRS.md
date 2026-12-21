# Pemetaan kebutuhan RPL (rpl.md) → SI-PINJAM

| ID | Kebutuhan | Implementasi |
|---|---|---|
| FR-01 | Registrasi dengan verifikasi email/NIM | `AuthController::registerPost`, email+identifier unik, token verifikasi. Dalam mode lokal email masuk ke log + link uji. Integrasi email production bergantung `mail()` hosting. |
| FR-02 | Login berdasarkan role | `AuthController::loginPost`, session role mahasiswa/dosen/admin |
| FR-03 | Batas menu sesuai role | `must_admin`, `must_borrower`, sidebar kondisional |
| FR-04 | Daftar fasilitas & status | `FacilityController::index`, `show`, status master, jumlah unit; ketersediaan menurut tanggal via form |
| FR-05 | Validasi jadwal | `date_from_input`, validasi mulai/akhir masa depan, `Facility::available` + row lock |
| FR-06 | Simpan pengajuan | `BookingController::store`, tabel bookings |
| FR-07 | Tampilkan status | `BookingController::index`, badge status |
| FR-08 | List pending admin | `AdminController::bookings` |
| FR-09 | Setujui/tolak + catatan | `AdminController::review`, validasi ulang bentrok dengan transaction lock; alasan wajib jika tolak |
| FR-10 | Update status peminjam | `Notification::create`, daftar notifikasi dan riwayat; email status tidak disiapkan karena opsional |
| FR-11 | Tambah/ubah/nonaktif fasilitas | `AdminController::facilitySave` dan `facilityForm` |
| FR-12 | Data nama/lokasi/kapasitas/status | tabel facilities, dilengkapi kode, kategori, jumlah unit, deskripsi |
| FR-13 | Riwayat/filter periode atau fasilitas | `ReportController::index`, `Booking::list` |
| FR-14 | Ekspor PDF/Excel | `PdfWriter` (PDF native), `XlsxWriter` (XLSX minimal) |
| NFR-03 | Backup berkala | `scripts/backup.php`; perlu scheduler OS/cron |
| NFR-04 | Password hash | `password_hash`, `password_verify` |
| NFR-05 | RBAC | Authorization di controller (bukan sekadar menyembunyikan tombol) |
| Business rule | Tidak ada double booking | Cek overlap rentang waktu berdasarkan *unit fisik* saat submit dan approval, `SELECT FOR UPDATE` |
| Business rule | Reminder pending 3 hari | Banner dashboard + `scripts/reminders.php` jika dijadwalkan |

**Belum dapat diklaim terpenuhi secara teruji:** NFR-01 (halaman ≤3 detik), NFR-02 (≥50 user simultan), reliability skenario gagal server (perlu pengujian integrasi). Hasil PDF/XLSX perlu diverifikasi setelah deployment sesuai browser/perangkat yang digunakan.

**TBD dari SRS:** koneksi SIAKAD, kebijakan pembatalan mandiri peminjaman, notifikasi WhatsApp/email status. Tidak ditambahkan kebijakan pembatalan tanpa keputusan stakeholder.
