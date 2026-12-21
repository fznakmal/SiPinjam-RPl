<?php
use function App\Core\{e,url,icon,category_icon};
$cardIcon = category_icon($facility['category']);
$availableNow = \App\Models\Facility::available((int)$facility['id'], date('Y-m-d H:i:s'), date('Y-m-d H:i:s', time()+60));
$cardTheme = match ($facility['category']) {'Aula' => 'purple','Proyektor' => 'blue','Audio' => 'peach','Laptop' => 'teal','Ruang Kelas' => 'sky',default => 'mint'};
?>
<article class="facility-card">
  <a href="<?= url('facility.show',['id'=>$facility['id']]) ?>" class="facility-card-art art-<?= e($cardTheme) ?>" aria-label="Detail <?= e($facility['name']) ?>">
    <span class="art-ring art-ring--one"></span><span class="art-ring art-ring--two"></span><span class="art-main-icon"><?= icon($cardIcon,68) ?></span><span class="art-category"><?= e($facility['category']) ?></span>
  </a>
  <div class="facility-card-body"><div class="facility-card-heading"><h3><a href="<?= url('facility.show',['id'=>$facility['id']]) ?>"><?= e($facility['name']) ?></a></h3><span class="availability-pill <?= $availableNow === 0 ? 'is-unavailable' : '' ?>"><?= $availableNow ?>/<?= (int) $facility['unit_total'] ?> tersedia</span></div><p class="facility-location"><?= icon('map',15) ?> <?= e($facility['location']) ?></p><div class="facility-meta"><span><?= icon('users',16) ?> Kapasitas <?= (int) $facility['capacity'] ?: '—' ?></span><span class="facility-code"><?= e($facility['code']) ?></span></div><a class="facility-card-link" href="<?= url('facility.show',['id'=>$facility['id']]) ?>">Lihat detail <?= icon('arrow-right',17) ?></a></div>
</article>
