<?php
declare(strict_types=1);
// Jadwalkan via Windows Task Scheduler / cron sekali per hari, misalnya pukul 08:00 WIB.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
require dirname(__DIR__) . '/bootstrap.php';
use App\Core\{Database,Notification};
$pdo = Database::get();
$pending = $pdo->query("SELECT b.id,b.booking_code,f.name AS facility_name,TIMESTAMPDIFF(DAY,b.created_at,NOW()) AS age FROM bookings b JOIN facilities f ON f.id=b.facility_id WHERE b.status='pending' AND b.created_at<=DATE_SUB(NOW(), INTERVAL 3 DAY)")->fetchAll();
$admins = $pdo->query("SELECT id FROM users WHERE role='admin'")->fetchAll();
foreach ($pending as $b) foreach ($admins as $a) {
    $key = 'reminder-' . $b['id'] . '-' . $a['id'] . '-' . date('Y-m-d');
    Notification::create((int) $a['id'], (int) $b['id'], 'Pengajuan menunggu lebih dari 3 hari', $b['booking_code'] . ' (' . $b['facility_name'] . ') belum diverifikasi selama ' . $b['age'] . ' hari.', $key);
}
echo 'Pengajuan terlambat: ' . count($pending) . "\n";
