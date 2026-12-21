<?php use function App\Core\{e,fmt_date,status_label}; ?>
<div class="table-scroll"><table class="data-table"><thead><tr><th>ID pengajuan</th><th>Fasilitas</th><?php if (!empty($showBorrower)): ?><th>Peminjam</th><?php endif; ?><th>Jadwal</th><th>Unit</th><th>Status</th></tr></thead><tbody>
<?php foreach ($bookings as $b): ?><tr>
<td><strong class="table-code"><?= e($b['booking_code']) ?></strong><small class="table-muted"><?= fmt_date($b['created_at'],'d M Y') ?></small></td>
<td><strong><?= e($b['facility_name']) ?></strong><small class="table-muted"><?= e($b['location']) ?></small></td>
<?php if (!empty($showBorrower)): ?><td><?= e($b['borrower_name']) ?><small class="table-muted"><?= e($b['identifier']) ?></small></td><?php endif; ?>
<td><strong><?= fmt_date($b['start_at'],'d M Y') ?></strong><small class="table-muted"><?= fmt_date($b['start_at'],'H:i') ?> – <?= fmt_date($b['end_at'],'d M, H:i') ?></small></td>
<td><?= (int) $b['quantity'] ?></td>
<td><span class="status-badge badge-<?= e($b['status']) ?>"><i></i><?= e(status_label($b['status'])) ?></span></td>
</tr><?php endforeach; ?>
<?php if (!$bookings): ?><tr><td colspan="<?= !empty($showBorrower)?6:5 ?>" class="table-empty">Belum ada pengajuan untuk ditampilkan.</td></tr><?php endif; ?>
</tbody></table></div>
