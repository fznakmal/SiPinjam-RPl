<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Database;
use App\Models\{Booking,Facility};
use function App\Core\{must_auth,view,user};

final class DashboardController
{
    public function home(): void
    {
        if (user()) { \App\Core\redirect('dashboard'); }
        view('auth/splash', ['title' => 'Selamat datang']);
    }

    public function index(): void
    {
        $u = must_auth();
        $pdo = Database::get();
        if ($u['role'] === 'admin') {
            $stats = [
                'facilities' => (int) $pdo->query("SELECT COUNT(*) FROM facilities WHERE status='active'")->fetchColumn(),
                'pending' => (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn(),
                'approved' => (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='approved'")->fetchColumn(),
                'users' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role<>'admin'")->fetchColumn(),
                'overdue' => (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending' AND created_at <= DATE_SUB(NOW(), INTERVAL 3 DAY)")->fetchColumn(),
            ];
            $recent = Booking::list(null, [], 6);
            $monthly = $pdo->query("SELECT DATE_FORMAT(created_at,'%b') AS month, COUNT(*) AS total FROM bookings WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY YEAR(created_at), MONTH(created_at), DATE_FORMAT(created_at,'%b') ORDER BY YEAR(created_at), MONTH(created_at)")->fetchAll();
        } else {
            $s = $pdo->prepare("SELECT status,COUNT(*) total FROM bookings WHERE user_id=? GROUP BY status");
            $s->execute([$u['id']]);
            $byStatus = array_column($s->fetchAll(), 'total', 'status');
            $stats = [
                'facilities' => (int) $pdo->query("SELECT COUNT(*) FROM facilities WHERE status='active'")->fetchColumn(),
                'pending' => (int) ($byStatus['pending'] ?? 0),
                'approved' => (int) ($byStatus['approved'] ?? 0),
                'total' => array_sum($byStatus),
            ];
            $recent = Booking::list((int) $u['id'], [], 5);
            $monthly = [];
        }
        $featured = array_slice(Facility::all(), 0, 3);
        view('dashboard/index', compact('stats','recent','featured','monthly') + ['title' => 'Dashboard']);
    }
}
