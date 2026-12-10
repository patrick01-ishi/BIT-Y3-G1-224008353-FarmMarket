<?php
declare(strict_types=1);
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;
    $file = dirname(__DIR__) . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) require $file;
});

if (!function_exists('url')) {
    function url(string $path = ''): string { return \App\Support\Url::to($path); }
}
