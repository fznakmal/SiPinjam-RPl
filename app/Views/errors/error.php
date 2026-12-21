<?php use function App\Core\{e,url,icon}; ?>
<div class="empty-state error-state"><span class="error-icon"><?= icon('info',52) ?></span><h1>Halaman tidak dapat ditampilkan</h1><p><?= e($message) ?></p><a class="btn-primary-app" href="<?= url('dashboard') ?>"><?= icon('arrow-left',18) ?> Kembali ke dashboard</a></div>
