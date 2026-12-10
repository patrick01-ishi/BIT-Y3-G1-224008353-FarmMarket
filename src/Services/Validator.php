<?php
declare(strict_types=1);
namespace App\Services;
final class Validator {
    public static function register(array $in): array {
        $d = [
            'username' => trim((string)($in['username'] ?? '')),
            'email'    => trim((string)($in['email'] ?? '')),
            'password' => (string)($in['password'] ?? ''),
            'confirm'  => (string)($in['confirm'] ?? ''),
            'role'     => (string)($in['role'] ?? 'buyer'),
        ];
        $e = [];
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $d['username'])) $e['username'] = 'Username: 3-30 letters, digits or underscore.';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $e['email'] = 'Enter a valid email address.';
        if (strlen($d['password']) < 8) $e['password'] = 'Password must be at least 8 characters.';
        if ($d['password'] !== $d['confirm']) $e['confirm'] = 'Passwords do not match.';
        if (!in_array($d['role'], ['buyer', 'farmer'], true)) $e['role'] = 'Role must be buyer or farmer.';
        return [$d, $e];
    }
    public static function farmer(array $in): array {
        $d = [
            'full_name' => trim((string)($in['full_name'] ?? '')),
            'phone'     => trim((string)($in['phone'] ?? '')),
            'location'  => trim((string)($in['location'] ?? '')),
        ];
        $e = [];
        if (mb_strlen($d['full_name']) < 3) $e['full_name'] = 'Full name must be at least 3 characters.';
        if (!preg_match('/^\+?[0-9]{9,15}$/', $d['phone'])) $e['phone'] = 'Phone must be 9-15 digits.';
        if (mb_strlen($d['location']) < 2) $e['location'] = 'Location is required.';
        return [$d, $e];
    }
    public static function produce(array $in): array {
        $d = [
            'name'         => trim((string)($in['name'] ?? '')),
            'quantity_kg'  => $in['quantity_kg'] ?? '',
            'price_per_kg' => $in['price_per_kg'] ?? '',
            'available'    => isset($in['available']) ? 1 : 0,
        ];
        $e = [];
        if (mb_strlen($d['name']) < 2 || mb_strlen($d['name']) > 100) $e['name'] = 'Name must be 2-100 characters.';
        if (!is_numeric($d['quantity_kg']) || (float)$d['quantity_kg'] < 0) $e['quantity_kg'] = 'Quantity must be 0 or more.';
        if (!is_numeric($d['price_per_kg']) || (float)$d['price_per_kg'] <= 0) $e['price_per_kg'] = 'Price must be greater than 0.';
        $d['quantity_kg'] = (float)$d['quantity_kg'];
        $d['price_per_kg'] = (float)$d['price_per_kg'];
        return [$d, $e];
    }
    public static function order(array $in): array {
        $d = ['produce_id' => (int)($in['produce_id'] ?? 0), 'quantity_kg' => $in['quantity_kg'] ?? ''];
        $e = [];
        if ($d['produce_id'] <= 0) $e['produce_id'] = 'Choose a produce item.';
        if (!is_numeric($d['quantity_kg']) || (float)$d['quantity_kg'] <= 0) $e['quantity_kg'] = 'Quantity must be greater than 0.';
        $d['quantity_kg'] = (float)$d['quantity_kg'];
        return [$d, $e];
    }
    public static function payment(array $in): array {
        $d = ['method' => (string)($in['method'] ?? ''), 'payer_phone' => trim((string)($in['payer_phone'] ?? ''))];
        $e = [];
        if (!in_array($d['method'], \App\Models\Payment::METHODS, true)) $e['method'] = 'Choose a payment method.';
        elseif ($d['method'] === 'Card (simulated)') $d['payer_phone'] = '';   // no card or phone data is collected for card
        elseif (!preg_match('/^\+?[0-9]{9,15}$/', $d['payer_phone'])) $e['payer_phone'] = 'Enter the mobile money number (9-15 digits).';
        $d['payer_phone'] = $d['payer_phone'] === '' ? null : $d['payer_phone'];
        return [$d, $e];
    }
}
