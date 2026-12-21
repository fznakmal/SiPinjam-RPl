<?php
declare(strict_types=1);
namespace App\Core;

final class Notification
{
    public static function create(int $userId, ?int $bookingId, string $title, string $message, ?string $dedupe = null): void
    {
        $s = Database::get()->prepare('INSERT IGNORE INTO notifications (user_id,booking_id,title,message,dedupe_key) VALUES (?,?,?,?,?)');
        $s->execute([$userId, $bookingId, $title, $message, $dedupe]);
    }

    public static function unread(int $userId): int
    {
        $s = Database::get()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND read_at IS NULL');
        $s->execute([$userId]); return (int) $s->fetchColumn();
    }
}
