<?php
declare(strict_types=1);
namespace App\Support;
final class Auth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return isset($_SESSION['user']); }
    public static function id(): int { return (int)($_SESSION['user']['user_id'] ?? 0); }
    public static function role(): string { return (string)($_SESSION['user']['role'] ?? ''); }
    public static function is(string ...$roles): bool { return in_array(self::role(), $roles, true); }
    public static function login(array $u): void {
        session_regenerate_id(true);
        $_SESSION['user'] = ['user_id' => (int)$u['user_id'], 'username' => $u['username'], 'role' => $u['role']];
    }
    public static function logout(): void {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
    }
    /** Redirect (HTML) or 401/403 (API) unless logged in with an allowed role. */
    public static function require(string ...$roles): void {
        $api = Url::isApi();
        if (!self::check()) {
            if ($api) Response::json(['ok' => false, 'error' => 'Login required'], 401);
            Flash::set('errors', ['Please log in first.']);
            Response::redirect('/login.php');
        }
        if ($roles && !self::is(...$roles)) {
            if ($api) Response::json(['ok' => false, 'error' => 'Forbidden'], 403);
            http_response_code(403); exit('Forbidden');
        }
    }
}
