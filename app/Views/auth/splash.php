<?php use function App\Core\{url,icon}; ?>
<div class="auth-intro"><span class="eyebrow">SELAMAT DATANG DI SI-PINJAM</span><h2>Solusi peminjaman fasilitas kampus</h2><p>Satu tempat untuk menemukan, memesan, dan memantau sarana prasarana kampus dengan mudah.</p></div>
<div style="background:#f1f6ff;border:1px solid #e1ebfc;border-radius:15px;padding:20px 22px;margin:23px 0 8px;"><div style="display:flex;align-items:center;gap:12px;color:#5275bd;"><?= icon('building',28) ?><strong style="color:#1e3c70;font-size:15px">Smart Campus Facility</strong></div><p style="margin:12px 0 0;font-size:12px;color:#798eaa">Fasilitas tersedia dalam satu katalog, pengajuan transparan, dan tanpa bentrok jadwal.</p></div>
<a href="<?= url('login') ?>" class="btn-primary-app auth-submit">Masuk ke aplikasi <?= icon('arrow-right',19) ?></a>
<p class="auth-switch">Belum memiliki akun? <a href="<?= url('register') ?>">Daftar sebagai peminjam</a></p>
