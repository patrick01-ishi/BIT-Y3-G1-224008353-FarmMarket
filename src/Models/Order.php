<?php
declare(strict_types=1);
namespace App\Models;
use App\Config\Database;
use RuntimeException;
final class Order {
    private const BASE = 'SELECT o.*, p.name AS produce_name, p.farmer_id, f.full_name AS farmer_name, u.username AS buyer_name,
        pay.payment_id, pay.status AS payment_status, pay.reference AS payment_ref
        FROM orders o JOIN produce p ON p.produce_id = o.produce_id
        JOIN farmers f ON f.farmer_id = p.farmer_id JOIN users u ON u.user_id = o.buyer_id
        LEFT JOIN payments pay ON pay.order_id = o.order_id';
    public static function forBuyer(int $uid): array {
        $s = Database::pdo()->prepare(self::BASE . ' WHERE o.buyer_id = :u ORDER BY o.created_at DESC, o.order_id DESC');
        $s->execute(['u' => $uid]); return $s->fetchAll();
    }
    public static function forFarmer(int $farmerId): array {
        $s = Database::pdo()->prepare(self::BASE . ' WHERE p.farmer_id = :f ORDER BY o.created_at DESC, o.order_id DESC');
        $s->execute(['f' => $farmerId]); return $s->fetchAll();
    }
    public static function everything(): array {
        return Database::pdo()->query(self::BASE . ' ORDER BY o.created_at DESC, o.order_id DESC')->fetchAll();
    }
    public static function find(int $id): ?array {
        $s = Database::pdo()->prepare(self::BASE . ' WHERE o.order_id = :id');
        $s->execute(['id' => $id]); return $s->fetch() ?: null;
    }
    /** Place an order atomically: lock the produce row, check stock, insert order, decrement stock. */
    public static function place(int $produceId, int $buyerId, float $qty): int {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $s = $pdo->prepare('SELECT quantity_kg, price_per_kg, available FROM produce WHERE produce_id = :id FOR UPDATE');
            $s->execute(['id' => $produceId]);
            $p = $s->fetch();
            if (!$p || !(int)$p['available']) throw new RuntimeException('This produce is not available.');
            if ($qty > (float)$p['quantity_kg']) throw new RuntimeException('Only ' . $p['quantity_kg'] . ' kg in stock.');
            $total = round($qty * (float)$p['price_per_kg'], 2);
            $i = $pdo->prepare('INSERT INTO orders (produce_id, buyer_id, quantity_kg, total) VALUES (:p, :b, :q, :t)');
            $i->execute(['p' => $produceId, 'b' => $buyerId, 'q' => $qty, 't' => $total]);
            $id = (int)$pdo->lastInsertId();
            $left = round((float)$p['quantity_kg'] - $qty, 2);
            $u = $pdo->prepare('UPDATE produce SET quantity_kg = :left, available = :av WHERE produce_id = :id');
            $u->execute(['left' => $left, 'av' => $left > 0 ? 1 : 0, 'id' => $produceId]);
            $pdo->commit();
            return $id;
        } catch (\Throwable $e) { $pdo->rollBack(); throw $e; }
    }
    /** Change status; cancelling puts the quantity back into stock. */
    public static function setStatus(int $id, string $new): void {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $o = self::find($id);
            if ($new === 'Cancelled' && in_array($o['status'], ['Pending', 'Confirmed'], true)) {
                $u = $pdo->prepare('UPDATE produce SET quantity_kg = quantity_kg + :q, available = 1 WHERE produce_id = :p');
                $u->execute(['q' => $o['quantity_kg'], 'p' => $o['produce_id']]);
            }
            if ($new === 'Cancelled') {   // simulated refund: the receipt stays on record but is stamped REFUNDED
                $r = $pdo->prepare("UPDATE payments SET status = 'Refunded' WHERE order_id = :id");
                $r->execute(['id' => $id]);
            }
            $s = $pdo->prepare('UPDATE orders SET status = :s WHERE order_id = :id');
            $s->execute(['s' => $new, 'id' => $id]);
            $pdo->commit();
        } catch (\Throwable $e) { $pdo->rollBack(); throw $e; }
    }
}
