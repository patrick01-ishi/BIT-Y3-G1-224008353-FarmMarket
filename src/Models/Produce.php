<?php
declare(strict_types=1);
namespace App\Models;
use App\Config\Database;
final class Produce {
    public static function all(string $search = '', bool $onlyAvailable = false): array {
        $sql = 'SELECT p.*, f.full_name AS farmer_name, f.location, f.user_id AS farmer_user_id
                FROM produce p JOIN farmers f ON f.farmer_id = p.farmer_id WHERE 1=1';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND (p.name LIKE :s1 OR f.location LIKE :s2 OR f.full_name LIKE :s3)';
            $like = '%' . addcslashes($search, '%_\\') . '%';
            $params = ['s1' => $like, 's2' => $like, 's3' => $like];
        }
        if ($onlyAvailable) $sql .= ' AND p.available = 1 AND p.quantity_kg > 0';
        $sql .= ' ORDER BY p.name';
        $s = Database::pdo()->prepare($sql);
        $s->execute($params);
        return $s->fetchAll();
    }
    public static function find(int $id): ?array {
        $s = Database::pdo()->prepare('SELECT p.*, f.full_name AS farmer_name, f.location, f.phone AS farmer_phone, f.user_id AS farmer_user_id
            FROM produce p JOIN farmers f ON f.farmer_id = p.farmer_id WHERE p.produce_id = :id');
        $s->execute(['id' => $id]);
        return $s->fetch() ?: null;
    }
    public static function create(array $d): int {
        $s = Database::pdo()->prepare('INSERT INTO produce (farmer_id, name, quantity_kg, price_per_kg, available, image_path)
            VALUES (:farmer_id, :name, :quantity_kg, :price_per_kg, :available, :image_path)');
        $s->execute($d);
        return (int)Database::pdo()->lastInsertId();
    }
    public static function update(int $id, array $d): void {
        $s = Database::pdo()->prepare('UPDATE produce SET name=:name, quantity_kg=:quantity_kg, price_per_kg=:price_per_kg, available=:available WHERE produce_id=:id');
        $s->execute(['name' => $d['name'], 'quantity_kg' => $d['quantity_kg'], 'price_per_kg' => $d['price_per_kg'], 'available' => $d['available'], 'id' => $id]);
    }
    public static function setImage(int $id, ?string $path): void {
        $s = Database::pdo()->prepare('UPDATE produce SET image_path = :p WHERE produce_id = :id');
        $s->execute(['p' => $path, 'id' => $id]);
    }
    public static function delete(int $id): void {
        $s = Database::pdo()->prepare('DELETE FROM produce WHERE produce_id = :id');
        $s->execute(['id' => $id]);
    }
    public static function stats(): array {
        return Database::pdo()->query("SELECT
            (SELECT COUNT(*) FROM produce) AS produce,
            (SELECT COUNT(*) FROM farmers) AS farmers,
            (SELECT COUNT(*) FROM orders) AS orders,
            (SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'Cancelled') AS revenue")->fetch();
    }
}
