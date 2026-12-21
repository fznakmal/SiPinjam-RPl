<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Database;

final class Booking
{
    public static function list(?int $userId = null, array $filters = [], int $limit = 100): array
    {
        $where = ['1 = 1']; $args = [];
        if ($userId !== null) { $where[] = 'b.user_id = ?'; $args[] = $userId; }
        if (!empty($filters['status'])) { $where[] = 'b.status = ?'; $args[] = $filters['status']; }
        if (!empty($filters['facility_id'])) { $where[] = 'b.facility_id = ?'; $args[] = (int) $filters['facility_id']; }
        if (!empty($filters['from'])) { $where[] = 'b.start_at >= ?'; $args[] = $filters['from'] . ' 00:00:00'; }
        if (!empty($filters['to'])) { $where[] = 'b.start_at < DATE_ADD(?, INTERVAL 1 DAY)'; $args[] = $filters['to']; }
        $sql = 'SELECT b.*, u.name AS borrower_name, u.identifier, f.name AS facility_name, f.location, f.category FROM bookings b JOIN users u ON u.id = b.user_id JOIN facilities f ON f.id = b.facility_id WHERE ' . implode(' AND ', $where) . ' ORDER BY b.created_at DESC, b.id DESC LIMIT ' . (int) $limit;
        $s = Database::get()->prepare($sql); $s->execute($args);
        return $s->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $s = Database::get()->prepare('SELECT b.*,u.name AS borrower_name,f.name AS facility_name,f.unit_total FROM bookings b JOIN users u ON u.id=b.user_id JOIN facilities f ON f.id=b.facility_id WHERE b.id=?');
        $s->execute([$id]); return $s->fetch() ?: null;
    }
}
