# Skenario Uji Manual SI-PINJAM (RPL)

| ID | Pengujian | Hasil yang diharapkan |
|---|---|---|
| T01 | Registrasi mahasiswa memakai NIM dan email baru | Akun tercipta belum terverifikasi; link email local dapat diakses |
| T02 | Login dengan password salah | Ditolak, pesan error; tidak masuk dashboard |
| T03 | Login sebelum verifikasi email | Ditolak sampai tautan valid digunakan |
| T04 | Mahasiswa mengakses `?r=admin.bookings` | HTTP 403 / akses ditolak |
| T05 | Ajukan dengan akhir < awal | Form/server menolak |
| T06 | Ajukan fasilitas yang sudah full booked pada jadwal sama | Server menolak pengajuan; availability 0 |
| T07 | 2 pengajuan pending untuk ruang, jadwal sama | Admin hanya dapat menyetujui satu; yang kedua ditolak saat klik setujui |
| T08 | 2 unit proyektor dari stok 4 disetujui di jam sama | Sisa tersedia 2; pengajuan 3 lagi tidak disetujui |
| T09 | Admin menolak tanpa alasan | Form/server meminta minimal 5 karakter |
| T10 | Admin menyetujui pengajuan | Status peminjam berubah, notifikasi tercipta |
| T11 | Admin menonaktifkan fasilitas dengan booking approved masa depan | Sistem mencegah sampai jadwal selesai |
| T12 | Filter laporan berdasarkan tanggal/fasilitas | Hasil terfilter; PDF dan XLSX mengikuti filter yang sama |
| T13 | Jalankan script reminders setelah pending >3 hari | Admin menerima notifikasi reminder maksimal satu per booking per hari |
| T14 | Jalankan script backup | File SQL valid tersimpan di storage/backups |
| T15 | Resize desktop 1440 → tablet 834 → mobile 390 | Drawer, kartu, form responsif, navigasi mobile muncul |

Catat bukti screenshot, tanggal pengujian, browser, dan hasil *actual* untuk laporan pengujian.
