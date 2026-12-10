<?php
declare(strict_types=1);
namespace App\Support;
/** Works at http://localhost/ProjectName/ (Apache/XAMPP) and at http://localhost:8000/ (php -S). */
final class Url {
    public static function base(): string {
        $s = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        if (str_ends_with($s, '/public/index.php')) return substr($s, 0, -strlen('/public/index.php'));
        return rtrim(str_replace('\\', '/', dirname($s)), '/');
    }
    /** Request path with the project folder (and optional /public) removed, e.g. "/produce.php". */
    public static function path(): string {
        $p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $b = self::base();
        if ($b !== '' && str_starts_with($p, $b)) $p = substr($p, strlen($b));
        if ($p === '/public' || str_starts_with($p, '/public/')) $p = substr($p, 7);
        $p = rtrim($p, '/');
        return $p === '' ? '/' : $p;
    }
    public static function isApi(): bool { return str_starts_with(self::path(), '/api/'); }
    public static function to(string $p): string { return self::base() . $p; }
}
