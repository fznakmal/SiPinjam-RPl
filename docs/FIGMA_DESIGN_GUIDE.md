# Design System SI-PINJAM (Acuan Figma + Implementasi Web)

Desain aplikasi mengikuti kebutuhan antarmuka pada `rpl.md` dengan penyesuaian ke konteks **fasilitas kampus UNINDRA**, bukan branding contoh perusahaan BES Informatics. Acuan adalah *deskripsi* mockup pada lampiran RPL; tidak terdapat file `.fig` asli di sumber. Implementasi HTML/CSS dan pratinjau `public/design-preview.html` adalah sumber acuan visual nyata.

## Frame Figma — gunakan Auto Layout, jangan fixed coordinate

| Ukuran target | Figma Frame | Grid & konten | Navigasi |
|---|---|---|---|
| Laptop/Desktop | 1440 × 900 | Sidebar 258 px; content fluid; margin 35–50px; stat 4 kolom; katalog 3 | Sidebar tetap + topbar |
| Tablet | 834 × 1112 | Margin 24px; statistik 2; katalog 2; form 1 kolom | Drawer hamburger |
| Mobile | 390 × 844 | Margin 16px; stat 2; fasilitas 1; form 1 kolom | Drawer + bottom tab (mahasiswa/dosen) |
| Mobile kecil | 320 × 700 | margin 16px; elemen berbaris & full width | Drawer + tab bawah |

Setiap frame perlu *constraints* ke horizontal fill; Auto Layout dengan gap 12/16/20/24, outer max width, dan komponen dengan varian breakpoint. Hindari menumpuk elemen kecil di ukuran mobile. Untuk tabel data panjang, gunakan horizontal scroll area.

## Design tokens

| Token | Nilai | Penggunaan |
|---|---|---|
| Navy 900 | `#0B1730` | Sidebar gelap |
| Navy 800 | `#101F3F` | Identitas merek |
| Primary 500 | `#4269ED` | CTA, navigasi aktif |
| Primary Hover | `#2C50D8` | Interaksi |
| Aqua Accent | `#7EEBE0` | Aksen/ilustrasi |
| Surface | `#F6F8FC` | Background halaman |
| Card | `#FFFFFF` | Kartu, form |
| Body Text | `#18233C` | Heading, data |
| Muted | `#7B879A` | Label pendukung |
| Border | `#E8EDF5` | Garis pemisah |
| Success | `#218557` | Disetujui |
| Warning | `#B9822C` | Menunggu |
| Danger | `#CF4D63` | Ditolak |
| Radius card | `16–20px` | Card & panel |
| Radius button | `10–11px` | CTA, form |

**Typography:** Plus Jakarta Sans jika tersedia, fallback Inter / Segoe UI / system-ui. Heading desktop 28–35px, mobile 26–28px; body 12–14px; label 10–12px. Tinggi tombol/input 44–51px agar mudah disentuh.

## Layar Figma yang direkomendasikan

1. **Splash / Welcome:** nama SI-PINJAM, deskripsi “Smart Campus Facility”, CTA Login dan Daftar.
2. **Login/Register/Reset:** layar split hero desktop; formulir penuh pada tablet/mobile; email, NIM/NIP, password.
3. **Dashboard Mahasiswa:** greeting, hero, ringkasan 4 stat, fasilitas terpilih, peminjaman terbaru.
4. **Katalog Fasilitas:** search + filter kategori, kartu aset dengan jumlah unit, lokasi, kapasitas.
5. **Detail Fasilitas:** ilustrasi, spesifikasi, jumlah unit, tombol pengajuan.
6. **Pengajuan Fasilitas:** date-time range, jumlah unit, cek ketersediaan, penanggung jawab, keperluan.
7. **Riwayat Saya:** kartu transaksi dengan status, jadwal, catatan admin.
8. **Dashboard Admin:** ringkasan fasilitas/pending/disetujui/pengguna, reminder terlambat.
9. **Verifikasi Sarpras:** daftar pengajuan, form catatan, tombol Setujui/Tolak, status.
10. **Kelola Fasilitas:** tabel + form tambah/edit/nonaktifkan.
11. **Laporan:** filter periode/fasilitas, 4 indikator, ekspor PDF/XLSX.
12. **Notifikasi:** daftar informasi status dan pengingat, tandai dibaca.

## Komponen Figma dan variants

- `Button / Primary, Secondary, Success, Danger` — normal, hover, disabled; padding horizontal 16px; tinggi minimum 44px.
- `Sidebar / Desktop, Drawer`; `Topbar / Desktop, Tablet, Mobile`; `BottomNav / MobileBorrower`.
- `StatCard / Info, Pending, Success, User`; `FacilityCard / Default`; `StatusBadge / Pending, Approved, Rejected, Completed`.
- `Input / Text, Select, Textarea, DateTime, Error, Success`; `Notification / Read, Unread`; `Table / Desktop, ScrollMobile`.
- `Breakpoint`: desktop >=1051; tablet 561–1050; mobile <=560. Pada 800px: fasilitas 2 kolom, konten detail/form 1 kolom.

## Cara membuat Figma dari implementasi

1. Buka `public/design-preview.html` di browser (file atau via localhost); lihat UI di lebar 1440, 834, 390.
2. Di Figma, buat 3 frame di atas. Salin warna dan tipografi sebagai Styles/Variables.
3. Buat komponen inti menggunakan Auto Layout, lalu adaptasi masing-masing frame mengikuti preview web.
4. Bila perlu, gunakan plugin Figma dari pihak ketiga yang mengimpor HTML halaman untuk mempercepat tahap visual, lalu cek hasilnya. **Pratinjau HTML ini tidak otomatis menghasilkan file `.fig` native.**

## QA responsif

- Minimal lebar 320px tanpa horizontal scroll seluruh halaman (tabel boleh di-scroll di dalam komponen).
- Tidak boleh ada CTA/field terpotong atau overlay menutupi form.
- Drawer dapat ditutup memakai overlay dan Escape.
- Kontras warna label/status harus tetap terbaca; teks dan informasi status tidak mengandalkan warna saja.
