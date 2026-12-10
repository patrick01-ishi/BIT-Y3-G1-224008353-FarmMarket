<?php
declare(strict_types=1);
namespace App\Support;
final class Flash {
    public static function set(string $k, mixed $v): void { $_SESSION['_flash'][$k] = $v; }
    public static function get(string $k, mixed $d = null): mixed {
        $v = $_SESSION['_flash'][$k] ?? $d; unset($_SESSION['_flash'][$k]); return $v;
    }
    public static function old(string $k, string $d = ''): string { return (string)($_SESSION['_old'][$k] ?? $d); }
    public static function clearOld(): void { unset($_SESSION['_old']); }
}
