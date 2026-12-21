<?php use function App\Core\{url,csrf_field,icon}; ?>
<div class="auth-intro"><span class="eyebrow">BERGABUNG DENGAN SI-PINJAM</span><h2>Buat akun baru</h2><p>Daftar sebagai mahasiswa atau dosen untuk mulai mengajukan fasilitas kampus.</p></div>
<form method="post" action="<?= url('register') ?>" class="auth-form">
<?= csrf_field() ?>
<label class="form-label app-label" for="name">Nama lengkap</label><input id="name" name="name" required minlength="3" maxlength="120" class="form-control app-input" placeholder="Nama sesuai identitas kampus" autocomplete="name">
<div class="form-grid-two mt-3"><div><label class="form-label app-label" for="role">Daftar sebagai</label><select id="role" name="role" class="form-select app-input"><option value="mahasiswa">Mahasiswa</option><option value="dosen">Dosen</option></select></div><div><label class="form-label app-label" for="identifier">NIM / NIDN / NIP</label><input id="identifier" name="identifier" required minlength="5" maxlength="30" pattern="[A-Za-z0-9.\-]{5,30}" class="form-control app-input" placeholder="Nomor identitas"></div></div>
<label class="form-label app-label mt-3" for="email">Alamat email</label><input id="email" name="email" required type="email" class="form-control app-input" placeholder="nama@email.com" autocomplete="email">
<label class="form-label app-label mt-3" for="password">Password</label><input id="password" name="password" required type="password" minlength="8" class="form-control app-input" placeholder="Minimal 8 karakter" autocomplete="new-password">
<button type="submit" class="btn-primary-app auth-submit">Daftar & verifikasi email <?= icon('arrow-right',19) ?></button>
</form><p class="auth-switch">Sudah punya akun? <a href="<?= url('login') ?>">Masuk</a></p>
