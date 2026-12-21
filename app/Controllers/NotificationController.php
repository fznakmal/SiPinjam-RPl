<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Database;
use function App\Core\{check_csrf,must_auth,redirect,view};

final class NotificationController
{
    public function index(): void
    {
        $u = must_auth();
        $s = Database::get()->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 100');
        $s->execute([$u['id']]);
        view('notifications/index', ['title' => 'Notifikasi', 'notifications' => $s->fetchAll()]);
    }

    public function markRead(): void
    {
        $u = must_auth(); check_csrf();
        $id = (int) ($_POST['id'] ?? 0);
        if ($id) {
            $s = Database::get()->prepare('UPDATE notifications SET read_at=NOW() WHERE id=? AND user_id=?');
            $s->execute([$id,$u['id']]);
        } else {
            $s = Database::get()->prepare('UPDATE notifications SET read_at=NOW() WHERE user_id=? AND read_at IS NULL');
            $s->execute([$u['id']]);
        }
        redirect('notifications');
    }
}
