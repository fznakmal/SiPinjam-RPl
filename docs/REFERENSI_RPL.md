Berikut adalah gabungan dari seluruh file (dokumen dan gambar) yang telah dikonversi dan disusun ke dalam format Markdown yang rapi.

***

# Rancang Bangun Aplikasi Peminjaman Fasilitas Kampus

**Dokumen Rekayasa Perangkat Lunak (RPL) diajukan untuk memenuhi persyaratan memperoleh gelar Sarjana**

**Anggota Kelompok 2:**
1. Fauzan Akmal (202343502422)
2. Ari Muhammad Ramadhan (202343502385)
3. Nicolas Hamonangan (202343502363)
4. Reynalldo Daffa Rayhan (202343502407)

**PROGRAM STUDI TEKNIK INFORMATIKA**
**FAKULTAS TEKNIK DAN ILMU KOMPUTER**
**UNIVERSITAS INDRA PRASTA PGRI**
**JAKARTA 2026**

---

## Latar Belakang dan Tujuan Sistem

**Latar Belakang:**
Proses peminjaman fasilitas kampus (ruang kelas, aula, proyektor, sound system, dll) di UNINDRA saat ini masih dilakukan secara manual, misalnya melalui WhatsApp, datang langsung ke bagian Sarana dan Prasarana (Sarpras), atau mengisi buku peminjaman fisik. Cara ini rawan *miscommunication*, data sulit dilacak, dan rentan terjadi bentrok jadwal (*double booking*) karena tidak ada validasi ketersediaan secara otomatis. Oleh karena itu, dibutuhkan sebuah aplikasi berbasis web (SI-PINJAM) yang dapat mengelola proses pengajuan, verifikasi, dan monitoring peminjaman fasilitas kampus antara mahasiswa/dosen dengan bagian Sarpras secara terkomputerisasi.

**Tujuan Sistem:**
*   Mempermudah pengajuan peminjaman fasilitas secara online.
*   Menyediakan informasi ketersediaan fasilitas secara *real-time* serta mencegah bentrok jadwal melalui validasi digital.
*   Mempermudah proses verifikasi dan persetujuan/penolakan pengajuan peminjaman oleh admin Sarpras.
*   Menyediakan laporan/rekap data peminjaman fasilitas untuk pihak Sarpras.

---

# DOKUMEN SOFTWARE REQUIREMENTS SPECIFICATION (SRS)
## SI-PINJAM (Aplikasi Peminjaman Fasilitas Kampus)

**Mata Kuliah:** Rekayasa Perangkat Lunak
**Disusun oleh:** Nicolas Hamonangan, Ari Muhammad Ramadhan, Reynalldo Daffa Rayhan, Fauzan Akmal.

### Daftar Isi
1. Introduction
   1.1 Purpose
   1.2 Document Conventions
   1.3 Intended Audience and Reading Suggestions
   1.4 Product Scope
   1.5 References
2. Overall Description
   2.1 Product Perspective
   2.2 Product Functions
   2.3 User Classes and Characteristics
   2.4 Operating Environment
   2.5 Design and Implementation Constraints
   2.6 User Documentation
   2.7 Assumptions and Dependencies
3. External Interface Requirements
   3.1 User Interfaces
   3.2 Hardware Interfaces
   3.3 Software Interfaces
   3.4 Communications Interfaces
4. System Features
   4.1 Autentikasi Pengguna
   4.2 Pengajuan Peminjaman Fasilitas
   4.3 Verifikasi / Approval Peminjaman
   4.4 Pengelolaan Data Fasilitas
   4.5 Laporan dan Riwayat Peminjaman
5. Other Nonfunctional Requirements
   5.1 Performance Requirements
   5.2 Safety Requirements
   5.3 Security Requirements
   5.4 Software Quality Attributes
   5.5 Business Rules
6. Other Requirements
Appendix A: Glossary
Appendix B: Analysis Models
Appendix C: To Be Determined List

---

## 1. Introduction

### 1.1 Purpose
Dokumen ini menjelaskan kebutuhan perangkat lunak untuk Sistem Peminjaman Fasilitas Kampus (SI-PINJAM), yang digunakan untuk mengelola proses pengajuan, verifikasi, dan monitoring peminjaman fasilitas kampus antara mahasiswa/dosen dengan bagian Sarana dan Prasarana (Sarpras) secara digital. Dokumen ini menjadi acuan bagi pengembang, penguji, dan stakeholder lain selama proses implementasi.

### 1.2 Document Conventions
Dokumen ini menggunakan penomoran FR (*Functional Requirement*) dan NFR (*Non-Functional Requirement*) untuk setiap kebutuhan. Setiap *requirement* bersifat unik, terukur, dan dapat diuji. Prioritas ditandai dengan Tinggi/Sedang/Rendah.

### 1.3 Intended Audience and Reading Suggestions
Dokumen ini ditujukan untuk:
*   Developer sistem
*   Dosen pengampu mata kuliah Rekayasa Perangkat Lunak
*   Mahasiswa (kelompok pengembang)
*   Tester / QA
*   Admin sistem (staf Sarpras)

### 1.4 Product Scope
SI-PINJAM merupakan aplikasi untuk manajemen peminjaman fasilitas kampus yang mencakup:
*   Pengajuan peminjaman fasilitas oleh mahasiswa/dosen
*   Verifikasi dan persetujuan oleh admin Sarpras
*   Monitoring status dan ketersediaan fasilitas
*   Laporan dan rekap riwayat peminjaman

Sistem ini bertujuan meningkatkan efisiensi proses peminjaman fasilitas dan mencegah bentrok jadwal (*double booking*) melalui validasi digital.

### 1.5 References
*   IEEE 29148: Systems and Software Engineering Requirements
*   Sommerville, Software Engineering
*   Pressman, Software Engineering: A Practitioner's Approach
*   Template SRS — Karl Wiegers

---

## 2. Overall Description

### 2.1 Product Perspective
SI-PINJAM adalah produk baru yang dikembangkan untuk menggantikan proses peminjaman fasilitas manual (form kertas dan WhatsApp) di UNINDRA. Sistem berdiri sendiri (*standalone application*) dan dapat diintegrasikan di kemudian hari dengan sistem akademik kampus (SIAKAD) untuk validasi data mahasiswa/dosen.

### 2.2 Product Functions
*   Registrasi dan login pengguna (mahasiswa, dosen, admin Sarpras)
*   Pengajuan peminjaman fasilitas dengan pilihan jadwal dan keperluan
*   Pengecekan otomatis ketersediaan fasilitas pada tanggal/jam yang diajukan
*   Verifikasi dan persetujuan/penolakan pengajuan oleh admin
*   Pengelolaan data master fasilitas (tambah, ubah, nonaktifkan)
*   Laporan riwayat dan rekap penggunaan fasilitas per periode

### 2.3 User Classes and Characteristics
*   **Mahasiswa/Dosen (Peminjam):** mengajukan dan memantau status peminjaman
*   **Admin Sarpras:** memverifikasi pengajuan, mengelola data fasilitas dan laporan
*   **Kepala Bagian Sarpras (opsional):** melihat laporan rekap penggunaan fasilitas

### 2.4 Operating Environment
*   Aplikasi web berbasis browser (Chrome, Firefox, Edge terbaru)
*   Server: XAMPP (local) / hosting PHP-MySQL (InfinityFree) untuk deployment
*   Database: MySQL
*   Dapat diakses dari perangkat desktop maupun mobile (*responsive*)

### 2.5 Design and Implementation Constraints
*   Dikembangkan dengan PHP Native (arsitektur MVC) dan PDO untuk akses database
*   Harus selesai dalam satu semester sesuai jadwal tugas mata kuliah
*   Menggunakan Bootstrap untuk antarmuka agar responsif

### 2.6 User Documentation
Akan disediakan manual penggunaan singkat (*user guide*) dalam bentuk dokumen PDF dan panduan di dalam aplikasi (*tooltip/help*).

### 2.7 Assumptions and Dependencies
*   Diasumsikan setiap pengguna memiliki akun email aktif untuk registrasi
*   Bergantung pada ketersediaan data fasilitas yang diinput admin di awal

---

## 3. External Interface Requirements

### 3.1 User Interfaces
Antarmuka web responsif dengan halaman utama: Login/Register, Dashboard, Form Pengajuan Peminjaman, Halaman Verifikasi (admin), Data Fasilitas, dan Laporan. Desain mengikuti prinsip UI sederhana dan konsisten menggunakan Bootstrap.

### 3.2 Hardware Interfaces
Tidak ada interaksi perangkat keras khusus; sistem hanya membutuhkan perangkat dengan browser dan koneksi internet.

### 3.3 Software Interfaces
*   Web server: Apache (XAMPP)
*   Database: MySQL diakses melalui PDO
*   Bahasa pemrograman: PHP Native (pola MVC)

### 3.4 Communications Interfaces
Komunikasi menggunakan protokol HTTP/HTTPS. Notifikasi status peminjaman dapat dikirim melalui email (opsional pengembangan lanjutan).

---

## 4. System Features

### 4.1 Autentikasi Pengguna
**Deskripsi:** Mengatur registrasi, login, dan hak akses berbeda untuk mahasiswa/dosen dan admin.

| ID | Deskripsi Kebutuhan |
| :--- | :--- |
| FR-01 | Sistem harus menyediakan form registrasi akun dengan verifikasi email/NIM. |
| FR-02 | Sistem harus memvalidasi login berdasarkan role (peminjam / admin). |
| FR-03 | Sistem harus membatasi akses menu sesuai hak akses pengguna. |

### 4.2 Pengajuan Peminjaman Fasilitas
**Deskripsi:** Memungkinkan peminjam mengajukan fasilitas beserta jadwal dan keperluan penggunaan.

| ID | Deskripsi Kebutuhan |
| :--- | :--- |
| FR-04 | Sistem harus menampilkan daftar fasilitas yang tersedia beserta statusnya. |
| FR-05 | Sistem harus memvalidasi bentuk jadwal sebelum pengajuan disimpan. |
| FR-06 | Sistem harus menyimpan data pengajuan (fasilitas, tanggal, jam, keperluan, penanggung jawab). |
| FR-07 | Sistem harus menampilkan status pengajuan (menunggu/disetujui/ditolak) ke peminjam. |

### 4.3 Verifikasi / Approval Peminjaman
**Deskripsi:** Memungkinkan admin Sarpras meninjau dan menyetujui/menolak pengajuan.

| ID | Deskripsi Kebutuhan |
| :--- | :--- |
| FR-08 | Sistem harus menampilkan daftar pengajuan yang menunggu verifikasi kepada admin. |
| FR-09 | Sistem harus memungkinkan admin menyetujui atau menolak pengajuan disertai catatan. |
| FR-10 | Sistem harus mengirim update status ke peminjam setelah keputusan dibuat. |

### 4.4 Pengelolaan Data Fasilitas
**Deskripsi:** Memungkinkan admin mengelola data master fasilitas kampus.

| ID | Deskripsi Kebutuhan |
| :--- | :--- |
| FR-11 | Sistem harus memungkinkan admin menambah, mengubah, dan menonaktifkan data fasilitas. |
| FR-12 | Sistem harus menyimpan atribut fasilitas: nama, lokasi, kapasitas, dan status. |

### 4.5 Laporan dan Riwayat Peminjaman
**Deskripsi:** Menyediakan rekap dan laporan penggunaan fasilitas untuk admin/kepala bagian.

| ID | Deskripsi Kebutuhan |
| :--- | :--- |
| FR-13 | Sistem harus menampilkan riwayat peminjaman berdasarkan rentang tanggal atau fasilitas. |
| FR-14 | Sistem harus dapat mengekspor laporan peminjaman ke format PDF/Excel. |

---

## 5. Other Nonfunctional Requirements

### 5.1 Performance Requirements
*   **NFR-01:** Sistem harus mampu memuat halaman dalam waktu maksimal 3 detik pada koneksi standar.
*   **NFR-02:** Sistem harus mampu menangani minimal 50 pengguna aktif secara bersamaan.

### 5.2 Safety Requirements
*   **NFR-03:** Sistem harus melakukan backup data peminjaman secara berkala.

### 5.3 Security Requirements
*   **NFR-04:** Password pengguna harus disimpan dalam bentuk hash (bukan plain text).
*   **NFR-05:** Sistem harus mencegah akses langsung ke fitur admin oleh peminjam (role-based access control).

### 5.4 Software Quality Attributes
*   **Usability:** antarmuka mudah digunakan mahasiswa tanpa pelatihan khusus.
*   **Maintainability:** kode mengikuti pola MVC agar mudah dikembangkan lebih lanjut.
*   **Reliability:** data peminjaman tidak boleh hilang meski terjadi kegagalan sistem sementara.

### 5.5 Business Rules
*   Satu fasilitas tidak dapat dipinjam oleh dua pihak pada waktu yang sama.
*   Pengajuan yang belum diverifikasi dalam 3 hari otomatis diingatkan ke admin.

---

## 6. Other Requirements
Sistem dirancang agar dapat dikembangkan lebih lanjut dengan integrasi notifikasi email/WhatsApp dan koneksi ke sistem akademik kampus pada tahap pengembangan berikutnya.

### Appendix A: Glossary
*   **SI-PINJAM:** Nama sistem — Sistem Peminjaman Fasilitas Kampus
*   **Sarpras:** Sarana dan Prasarana, unit pengelola fasilitas kampus
*   **Peminjam:** Mahasiswa atau dosen yang mengajukan peminjaman fasilitas
*   **FR:** Functional Requirement — kebutuhan fungsional sistem
*   **NFR:** Non-Functional Requirement — kebutuhan non-fungsional sistem

### Appendix B: Analysis Models
Model analisis (Use Case Diagram, Activity Diagram, dan Entity Relationship Diagram/ERD) akan dilampirkan pada dokumen perancangan sistem (tahap desain), disusun berdasarkan kebutuhan fungsional pada Bab 4. *(Lihat bagian Visualisasi UML di bawah).*

### Appendix C: To Be Determined List
*   **[TBD-1]** Mekanisme integrasi dengan SIAKAD kampus
*   **[TBD-2]** Kebijakan pembatalan peminjaman oleh peminjam
*   **[TBD-3]** Kebutuhan notifikasi via WhatsApp/email

---

## LAMPIRAN VISUALISASI DESAIN & ANALISIS

### 1. UML Activity Diagram Mahasiswa
*Menggambarkan alur aktivitas mahasiswa dan sistem.*
*   **Mahasiswa:** Membuka app/web -> Login user/password -> Melihat menu fasilitas -> Melihat daftar fasilitas -> Memilih salah satu fasilitas -> Melihat detail fasilitas -> (Cek fasilitas lain? Ya/Tidak) -> Keluar menu fasilitas.
*   **Sistem:** Memverifikasi login -> (Login berhasil? Tidak: Menampilkan pesan login gagal / Ya: Menampilkan dashboard mahasiswa) -> Menyediakan daftar fasilitas -> Menampilkan detail nama, gambar, foto, deskripsi -> (Jika memilih fasilitas lain: kembali ke daftar) / (Kembali ke dashboard).

### 2. UML Use Case Diagram
*   **Actor:** User/Mahasiswa, Actor (Admin)
*   **Use Case Mahasiswa:** Login, Melihat daftar fasilitas, Ajukan pinjaman fasilitas, Pilih tanggal dan waktu, Isi keperluan peminjaman, Melihat status peminjaman.
*   **Relasi Include:** Ajukan pinjaman fasilitas `<<include>>` Cek ketersediaan fasilitas `<<include>>` Simpan pengajuan peminjaman.
*   **Use Case Admin:** Login, Kelola data fasilitas, Verifikasi pengajuan, Setujui/tolak pengajuan, Kirim notifikasi.
*   **Relasi:** Setujui/tolak pengajuan `<<Use>>` Kirim notifikasi. Kirim notifikasi mengarah ke Melihat status peminjaman (Mahasiswa).

### 3. Arsitektur Sistem (MVC)
*   **Presentation (UI/UX):** Login page, Dashboard mahasiswa, Halaman fasilitas, Detail fasilitas.
*   **Business Logic Layer:** Auth controller, Fasilitas controller, Mahasiswa controller.
*   **Data Access Layer:** Fasilitas repository, Mahasiswa repository, Auth repository.
*   **Model:** Mahasiswa, Login page, User, Koneksi.
*   **Database:** MySQL.

### 4. UI/UX Design Mockup (Figma)
*Referensi desain antarmuka aplikasi (Contoh: Aplikasi Peminjaman dan Pengembalian Barang pada PT. BES INFORMATICS INDONESIA)*
*   **Splash Screen:** Menampilkan logo "BES INFORMATICS", judul "Aplikasi Peminjaman dan Pengembalian Barang", dan keterangan "Smart Asset Management".
*   **Login Screen:** Form login dengan input email/NIP dan password, tombol "Login", serta opsi "Lupa Password?".
*   **Dashboard Karyawan:** Menampilkan sapaan "Halo, Arif", ringkasan statistik (Total Barang, Barang Tersedia), tombol pengajuan, dan daftar "Transaksi terbaru".
*   **Katalog Barang:** Daftar inventaris yang dapat dipinjam dengan filter (Semua, Laptop, Proyektor, Lainnya). Menampilkan item seperti Lenovo ThinkPad T14, Epson EB-X51, dll.
*   **Detail Barang:** Menampilkan gambar barang, nama, jumlah unit tersedia/total, spesifikasi & kelengkapan, serta tombol "Ajukan Peminjaman".