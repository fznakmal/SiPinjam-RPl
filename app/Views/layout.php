<?php
use function App\Core\{e,url,asset,user,icon,csrf_field,flash};
use App\Core\Notification;
$account = user();
$activeRoute = (string) ($_GET['r'] ?? 'dashboard');
$isAuth = !$account;
$noticeOk = flash('success'); $noticeError = flash('error');
$unread = $account ? Notification::unread((int) $account['id']) : 0;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
  <meta name="theme-color" content="#102044">
  <meta name="description" content="SI-PINJAM: Sistem peminjaman fasilitas kampus UNINDRA">
  <title><?= e($title ?? 'SI-PINJAM') ?> · SI-PINJAM</title>
  <link rel="stylesheet" href="<?= asset('css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
  <script defer src="<?= asset('js/app.js') ?>"></script>
</head>
<body class="<?= $isAuth ? 'auth-body' : 'app-body' ?>">
<?php if ($isAuth): ?>
  <main class="auth-layout">
    <aside class="auth-hero">
      <a class="brand brand--light" href="<?= url('login') ?>">
        <span class="brand-mark">S<span class="mark-dot"></span></span>
        <span class="brand-text"><strong>SI-PINJAM</strong><small>Kampus lebih terorganisir</small></span>
      </a>
      <div class="hero-orb hero-orb--one"></div><div class="hero-orb hero-orb--two"></div>
      <div class="auth-hero-content">
        <span class="eyebrow eyebrow-light">PLATFORM SARANA & PRASARANA</span>
        <h1>Semua fasilitas kampus, <em>lebih mudah dipinjam.</em></h1>
        <p>Ajukan kebutuhan ruang dan peralatan dalam satu platform. Pantau ketersediaan, jadwal, dan persetujuan secara transparan.</p>
        <div class="hero-feature"><span class="hero-feature-icon"><?= icon('check-circle',22) ?></span><span>Pengajuan online & status terpantau</span></div>
        <div class="hero-feature"><span class="hero-feature-icon"><?= icon('calendar',22) ?></span><span>Jadwal yang transparan dan terintegrasi</span></div>
      </div>
      <div class="auth-hero-footer">UNIVERSITAS INDRAPRASTA PGRI <span>© <?= date('Y') ?></span></div>
    </aside>
    <section class="auth-content">
      <div class="auth-mobile-brand"><span class="brand-mark">S<span class="mark-dot"></span></span><span>SI-PINJAM</span></div>
      <div class="auth-form-wrap">
        <?php if ($noticeOk): ?><div class="alert alert-success app-alert" role="status"><?= e($noticeOk) ?></div><?php endif; ?>
        <?php if ($noticeError): ?><div class="alert alert-danger app-alert" role="alert"><?= e($noticeError) ?></div><?php endif; ?>
        <?php if (\App\Core\App::config('environment') === 'local' && !empty($_SESSION['dev_link'])): ?>
          <div class="alert alert-warning app-alert">Mode lokal: email disimpan di <code>storage/logs/mail.log</code>.<br><a href="<?= e($_SESSION['dev_link']) ?>">Buka tautan verifikasi/reset untuk pengujian</a>.</div>
        <?php endif; ?>
        <?= $content ?>
      </div>
      <p class="auth-legal">Sistem Peminjaman Fasilitas Kampus · Proyek RPL 2026</p>
    </section>
  </main>
<?php else: ?>
  <div class="sidebar-overlay" id="sidebar-overlay"></div>
  <aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
    <div class="sidebar-head">
      <a class="brand brand--light" href="<?= url('dashboard') ?>"><span class="brand-mark">S<span class="mark-dot"></span></span><span class="brand-text"><strong>SI-PINJAM</strong><small>Campus Facility Hub</small></span></a>
    </div>
    <div class="sidebar-scroller">
      <div class="nav-caption">MENU UTAMA</div>
      <nav class="sidebar-nav">
        <a class="nav-entry <?= $activeRoute === 'dashboard' || $activeRoute === '' ? 'is-active' : '' ?>" href="<?= url('dashboard') ?>"><?= icon('grid',19) ?><span>Dashboard</span></a>
        <a class="nav-entry <?= str_starts_with($activeRoute,'facilit') || $activeRoute === 'facility.show' ? 'is-active' : '' ?>" href="<?= url('facilities') ?>"><?= icon('box',19) ?><span>Katalog Fasilitas</span></a>
        <?php if ($account['role'] === 'admin'): ?>
          <a class="nav-entry <?= $activeRoute === 'admin.bookings' ? 'is-active' : '' ?>" href="<?= url('admin.bookings') ?>"><?= icon('check-circle',19) ?><span>Verifikasi</span></a>
          <a class="nav-entry <?= str_starts_with($activeRoute,'admin.facilit') ? 'is-active' : '' ?>" href="<?= url('admin.facilities') ?>"><?= icon('sliders',19) ?><span>Kelola Fasilitas</span></a>
          <div class="nav-caption nav-caption--secondary">ANALISIS</div>
          <a class="nav-entry <?= str_starts_with($activeRoute,'reports') ? 'is-active' : '' ?>" href="<?= url('reports') ?>"><?= icon('chart',19) ?><span>Laporan</span></a>
        <?php else: ?>
          <a class="nav-entry <?= str_starts_with($activeRoute,'booking') ? 'is-active' : '' ?>" href="<?= url('bookings') ?>"><?= icon('calendar',19) ?><span>Peminjaman Saya</span></a>
        <?php endif; ?>
        <a class="nav-entry <?= $activeRoute === 'notifications' ? 'is-active' : '' ?>" href="<?= url('notifications') ?>"><?= icon('bell',19) ?><span>Notifikasi</span><?php if ($unread): ?><b class="nav-counter"><?= $unread ?></b><?php endif; ?></a>
      </nav>
      <div class="sidebar-help"><span class="sidebar-help-icon"><?= icon('shield',24) ?></span><strong>Butuh bantuan?</strong><p>Hubungi admin Sarpras untuk kendala pengajuan fasilitas.</p><small>Layanan Sarpras Kampus</small></div>
    </div>
    <div class="sidebar-foot"><span class="avatar avatar--light"><?= e(strtoupper(substr($account['name'],0,1))) ?></span><span class="sidebar-user"><strong><?= e($account['name']) ?></strong><small><?= e($account['role'] === 'admin' ? 'Admin Sarpras' : ucfirst($account['role'])) ?></small></span></div>
  </aside>
  <div class="app-main">
    <header class="topbar">
      <div class="topbar-start"><button type="button" class="icon-button menu-button" id="menu-button" aria-label="Buka menu"><?= icon('menu',23) ?></button><div class="breadcrumbs"><span>SI-PINJAM</span><span class="crumb-divider">/</span><strong><?= e($title ?? 'Dashboard') ?></strong></div></div>
      <div class="topbar-end"><span class="topbar-date"><?= date('d M Y') ?></span><a href="<?= url('notifications') ?>" class="icon-button bell-button" aria-label="Notifikasi"><?= icon('bell',20) ?><?php if ($unread): ?><i class="notify-dot"></i><?php endif; ?></a><div class="user-chip"><span class="avatar"><?= e(strtoupper(substr($account['name'],0,1))) ?></span><span class="user-chip-info"><strong><?= e(explode(' ', $account['name'])[0]) ?></strong><small><?= e($account['role']==='admin'?'Sarpras':ucfirst($account['role'])) ?></small></span></div></div>
    </header>
    <main class="page-content" id="main-content">
      <?php if ($noticeOk): ?><div class="alert alert-success app-alert" role="status"><?= e($noticeOk) ?></div><?php endif; ?>
      <?php if ($noticeError): ?><div class="alert alert-danger app-alert" role="alert"><?= e($noticeError) ?></div><?php endif; ?>
      <?= $content ?>
      <footer class="app-footer"><span>© <?= date('Y') ?> SI-PINJAM · Universitas Indraprasta PGRI</span><form method="post" action="<?= url('logout') ?>"><?= csrf_field() ?><button type="submit" class="footer-logout"><?= icon('logout',15) ?> Keluar akun</button></form></footer>
    </main>
  </div>
  <?php if ($account['role'] !== 'admin'): ?>
    <nav class="mobile-bottom-nav" aria-label="Navigasi cepat">
      <a class="<?= $activeRoute==='dashboard'?'selected':'' ?>" href="<?= url('dashboard') ?>"><?= icon('grid',20) ?><small>Beranda</small></a>
      <a class="<?= str_starts_with($activeRoute,'facilit')?'selected':'' ?>" href="<?= url('facilities') ?>"><?= icon('box',20) ?><small>Fasilitas</small></a>
      <a class="<?= str_starts_with($activeRoute,'booking')?'selected':'' ?>" href="<?= url('bookings') ?>"><?= icon('calendar',20) ?><small>Pinjaman</small></a>
      <a class="<?= $activeRoute==='notifications'?'selected':'' ?>" href="<?= url('notifications') ?>"><?= icon('bell',20) ?><small>Notifikasi</small></a>
    </nav>
  <?php endif; ?>
<?php endif; ?>
</body>
</html>
