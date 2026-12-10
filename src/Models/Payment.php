<?php
declare(strict_types=1);
namespace App\Models;
use App\Config\Database;
use RuntimeException;
final class Payment {
    public const METHODS = ['MTN MoMo', 'Airtel Money', 'Card (simulated)'];
    private const BASE = 'SELECT pay.*, o.quantity_kg, o.buyer_id, o.status AS order_status, p.name AS produce_name, p.farmer_id,
        f.full_name AS farmer_name, f.user_id AS farmer_user_id, u.username AS buyer_name, u.email AS buyer_email
        FROM payments pay JOIN orders o ON o.order_id = pay.order_id JOIN produce p ON p.produce_id = o.produce_id
        JOIN farmers f ON f.farmer_id = p.farmer_id JOIN users u ON u.user_id = o.buyer_id';
    private const ORDER = ' ORDER BY pay.paid_at DESC, pay.payment_id DESC';

    public static function findByOrder(int $orderId): ?array {
        $s = Database::pdo()->prepare(self::BASE . ' WHERE pay.order_id = :o');
        $s->execute(['o' => $orderId]); return $s->fetch() ?: null;
    }
    public static function forBuyer(int $uid): array {
        $s = Database::pdo()->prepare(self::BASE . ' WHERE o.buyer_id = :u' . self::ORDER);
        $s->execute(['u' => $uid]); return $s->fetchAll();
    }
    public static function forFarmer(int $farmerId): array {
        $s = Database::pdo()->prepare(self::BASE . ' WHERE p.farmer_id = :f' . self::ORDER);
        $s->execute(['f' => $farmerId]); return $s->fetchAll();
    }
    public static function everything(): array { return Database::pdo()->query(self::BASE . self::ORDER)->fetchAll(); }
    /** Payments the given user may see: buyer = own, farmer = for own produce, admin = all. */
    public static function visibleTo(string $role, int $uid): array {
        if ($role === 'admin') return self::everything();
        if ($role === 'farmer') { $f = Farmer::findByUser($uid); return $f ? self::forFarmer((int)$f['farmer_id']) : []; }
        return self::forBuyer($uid);
    }
    /** @return array{count:int,total:float} counting only payments that are still 'Paid' (not refunded). */
    public static function summary(string $role, int $uid): array {
        $n = 0; $t = 0.0;
        foreach (self::visibleTo($role, $uid) as $p) if ($p['status'] === 'Paid') { $n++; $t += (float)$p['amount']; }
        return ['count' => $n, 'total' => $t];
    }
    /** Record a simulated payment atomically; the UNIQUE order_id stops a double payment. */
    public static function create(int $orderId, int $buyerId, string $method, ?string $phone): void {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $s = $pdo->prepare('SELECT buyer_id, total, status FROM orders WHERE order_id = :id FOR UPDATE');
            $s->execute(['id' => $orderId]); $o = $s->fetch();
            if (!$o || (int)$o['buyer_id'] !== $buyerId) throw new RuntimeException('Order not found.');
            if ($o['status'] === 'Cancelled') throw new RuntimeException('A cancelled order cannot be paid.');
            $x = $pdo->prepare('SELECT 1 FROM payments WHERE order_id = :id');
            $x->execute(['id' => $orderId]);
            if ($x->fetchColumn()) throw new RuntimeException('This order is already paid.');
            $ref = 'FM-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $i = $pdo->prepare('INSERT INTO payments (order_id, method, payer_phone, amount, reference) VALUES (:o, :m, :p, :a, :r)');
            $i->execute(['o' => $orderId, 'm' => $method, 'p' => $phone, 'a' => $o['total'], 'r' => $ref]);
            $pdo->commit();
        } catch (\Throwable $e) { $pdo->rollBack(); throw $e; }
    }
}
