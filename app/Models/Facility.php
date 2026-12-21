<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Database;
use PDO;

final class Facility
{
    public static function all(bool $includeInactive = false, string $search = '', string $category = ''): array
    {
        $where = $includeInactive ? ['1=1'] : ["f.status = 'active'"];
        $args = [];
        if ($search !== '') {
            $where[] = '(f.name LIKE ? OR f.location LIKE ? OR f.code LIKE ?)';
            $args = array_merge($args, array_fill(0, 3, '%' . $search . '%'));
        }
        if ($category !== '') {
            $where[] = 'f.category = ?'; $args[] = $category;
        }
        $query = 'SELECT f.* FROM facilities f WHERE ' . implode(' AND ', $where) . ' ORDER BY f.status = \'active\' DESC, f.name';
        $s = Database::get()->prepare($query);
        $s->execute($args);
        return $s->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $s = Database::get()->prepare('SELECT * FROM facilities WHERE id = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public static function available(int $id, string $start, string $end, ?int $excludeId = null): int
    {
        $facility = self::find($id);
        if (!$facility || $facility['status'] !== 'active') return 0;
        $sql = "SELECT COALESCE(SUM(quantity), 0) FROM bookings WHERE facility_id = ? AND status = 'approved' AND start_at < ? AND end_at > ?";
        $args = [$id, $end, $start];
        if ($excludeId !== null) { $sql .= ' AND id <> ?'; $args[] = $excludeId; }
        $s = Database::get()->prepare($sql);
        $s->execute($args);
        return max(0, (int) $facility['unit_total'] - (int) $s->fetchColumn());
    }
}
