<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Database;
use PDO;

final class User
{
    public static function byEmail(string $email): ?array
    {
        $s = Database::get()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $s->execute([$email]);
        return $s->fetch() ?: null;
    }

    public static function byToken(string $field, string $token): ?array
    {
        if (!in_array($field, ['verification_token_hash', 'reset_token_hash'], true)) return null;
        $s = Database::get()->prepare("SELECT * FROM users WHERE {$field} = ? LIMIT 1");
        $s->execute([hash('sha256', $token)]);
        return $s->fetch() ?: null;
    }

    public static function create(string $name, string $email, string $identifier, string $role, string $password, string $token): void
    {
        $s = Database::get()->prepare('INSERT INTO users (name,email,identifier,role,password_hash,verification_token_hash,verification_expires_at) VALUES (?,?,?,?,?,?, DATE_ADD(NOW(), INTERVAL 1 DAY))');
        $s->execute([$name, $email, $identifier, $role, password_hash($password, PASSWORD_DEFAULT), hash('sha256', $token)]);
    }
}
