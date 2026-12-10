<?php
declare(strict_types=1);
namespace App\Models;
use App\Config\Database;
final class Farmer {
    public static function all(): array {
        return Database::pdo()->query(
            'SELECT f.*, u.username, (SELECT COUNT(*) FROM produce p WHERE p.farmer_id = f.farmer_id) AS produce_count
             FROM farmers f JOIN users u ON u.user_id = f.user_id ORDER BY f.full_name')->fetchAll();
    }
    public static function find(int $id): ?array {
        $s = Database::pdo()->prepare('SELECT * FROM farmers WHERE farmer_id = :id');
        $s->execute(['id' => $id]);
        return $s->fetch() ?: null;
    }
    public static function findByUser(int $userId): ?array {
        $s = Database::pdo()->prepare('SELECT * FROM farmers WHERE user_id = :u');
        $s->execute(['u' => $userId]);
        return $s->fetch() ?: null;
    }
    public static function create(array $d): int {
        $s = Database::pdo()->prepare('INSERT INTO farmers (full_name, phone, location, user_id) VALUES (:full_name, :phone, :location, :user_id)');
        $s->execute($d);
        return (int)Database::pdo()->lastInsertId();
    }
    public static function update(int $id, array $d): void {
        $s = Database::pdo()->prepare('UPDATE farmers SET full_name=:full_name, phone=:phone, location=:location WHERE farmer_id=:id');
        $s->execute($d + ['id' => $id]);
    }
    public static function delete(int $id): void {
        $s = Database::pdo()->prepare('DELETE FROM farmers WHERE farmer_id = :id');
        $s->execute(['id' => $id]);
    }
}
