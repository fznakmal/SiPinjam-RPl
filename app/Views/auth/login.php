<?php use function App\Core\{e,url,csrf_field,icon}; ?>
<div class="auth-intro"><span class="eyebrow">SELAMAT DATANG KEMBALI 👋</span><h2>Masuk ke akunmu</h2><p>Kelola peminjaman fasilitas dengan lebih mudah dan terstruktur.</p></div>
<form method="post" action="<?= url('login') ?>" class="auth-form">
  <?= csrf_field() ?>
  <label for="email" class="form-label app-label">Alamat email</label>
  <div class="input-icon"><?= icon('mail',19) ?><input id="email" type="email" name="email" class="form-control app-input" placeholder="nama@email.com" autocomplete="email" required autofocus></div>
  <div class="d-flex align-items-center justify-content-between mt-4 mb-2"><label for="password" class="form-label app-label mb-0">Password</label><a class="text-link small" href="<?= url('forgot') ?>">Lupa password?</a></div>
  <div class="input-icon"><?= icon('shield',19) ?><input id="password" type="password" name="password" class="form-control app-input" placeholder="Masukkan password" autocomplete="current-password" required minlength="8"></div>
  <button type="submit" class="btn-primary-app auth-submit">Masuk sekarang <?= icon('arrow-right',19) ?></button>
</form>
<p class="auth-switch">Belum punya akun? <a href="<?= url('register') ?>">Daftar sekarang</a></p>
<div class="auth-divider"><span>Akses untuk mahasiswa, dosen, dan admin Sarpras</span></div>
