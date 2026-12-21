<?php use function App\Core\{url,csrf_field,icon}; ?>
<div class="auth-intro"><span class="eyebrow">PEMULIHAN AKUN</span><h2>Lupa password?</h2><p>Masukkan email akunmu. Kami akan mengirimkan tautan untuk membuat password baru.</p></div>
<form method="post" action="<?= url('forgot') ?>" class="auth-form"><?= csrf_field() ?><label for="email" class="form-label app-label">Alamat email</label><input type="email" id="email" name="email" required class="form-control app-input" placeholder="nama@email.com"><button class="btn-primary-app auth-submit">Kirim tautan reset <?= icon('arrow-right',19) ?></button></form>
<p class="auth-switch"><a href="<?= url('login') ?>">← Kembali ke halaman masuk</a></p>
