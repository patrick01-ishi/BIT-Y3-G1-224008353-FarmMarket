<?php
declare(strict_types=1);
namespace App\Models;
use App\Config\Database;
final class User {
    public static function findByUsername(string $u): ?array {
        $s = Database::pdo()->prepare('SELECT * FROM users WHERE username = :u');
        $s->execute(['u' => $u]);
        return $s->fetch() ?: null;
    }
    public static function exists(string $username, string $email): array {
        $s = Database::pdo()->prepare('SELECT username, email FROM users WHERE username = :u OR email = :e');
        $s->execute(['u' => $username, 'e' => $email]);
        return $s->fetchAll();
    }
    public static function create(string $username, string $email, string $password, string $role): int {
        $s = Database::pdo()->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :h, :r)');
        $s->execute(['u' => $username, 'e' => $email, 'h' => password_hash($password, PASSWORD_DEFAULT), 'r' => $role]);
        return (int)Database::pdo()->lastInsertId();
    }
}
