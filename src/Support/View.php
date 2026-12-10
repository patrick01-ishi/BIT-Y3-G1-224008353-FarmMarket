<?php
declare(strict_types=1);
namespace App\Support;
final class View {
    public static function render(string $template, array $data = []): void {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/' . $template . '.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }
    /** Renders a template inside a minimal page (no site header/menu/footer), e.g. the receipt. */
    public static function renderStandalone(string $template, array $data = []): void {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../Views/' . $template . '.php';
    }

    public static function e(mixed $v): string {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }
    /** Product photo, or the logo placeholder when there is no photo (or its file is missing). */
    public static function productImage(array $p, string $extra = ''): string {
        $class = trim('thumb ' . $extra);
        if (Upload::exists($p['image_path'] ?? null)) {
            return '<img class="' . $class . '" src="' . self::e(url('/' . $p['image_path'])) . '" alt="' . self::e($p['name']) . '">';
        }
        return '<div class="' . $class . ' placeholder" aria-hidden="true"><img src="' . self::e(url('/assets/img/logo.svg')) . '" alt="" width="56" height="56"></div>';
    }
    /** Inline SVG icons (no external files, so they work offline and print cleanly). */
    public static function icon(string $name): string {
        $paths = [
            'receipt' => '<path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
            'check'   => '<circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/>',
            'print'   => '<path d="M6 9V2h12v7"/><rect x="4" y="9" width="16" height="9" rx="2"/><path d="M7 14h10v8H7z"/>',
        ];
        return '<svg class="icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
    }
}
