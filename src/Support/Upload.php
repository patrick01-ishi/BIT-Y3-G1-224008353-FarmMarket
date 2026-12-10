<?php
declare(strict_types=1);
namespace App\Support;
final class Upload {
    private const MAX_BYTES = 2 * 1024 * 1024;                       // 2 MB
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const DIR = 'uploads/produce';

    /** True when the user actually chose a file. */
    public static function has(?array $f): bool {
        return $f !== null && ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }
    /** Returns an error message, or null when the file is acceptable (or none was sent). */
    public static function check(?array $f): ?string {
        if (!self::has($f)) return null;
        if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) return 'Image is too large (max 2 MB).';
        if ($f['error'] !== UPLOAD_ERR_OK) return 'Image upload failed. Try again.';
        if ($f['size'] > self::MAX_BYTES) return 'Image is too large (max 2 MB).';
        if (!is_uploaded_file($f['tmp_name'])) return 'Invalid upload.';
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);   // real content, not the client's claim
        if (!isset(self::TYPES[$mime])) return 'Image must be JPG, PNG or WEBP.';
        if (@getimagesize($f['tmp_name']) === false) return 'File is not a valid image.';
        return null;
    }
    /** Move a checked file into public/uploads/produce with a random name. Returns the relative path. */
    public static function store(array $f): string {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];
        $dir = dirname(__DIR__, 2) . '/public/' . self::DIR;
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) throw new \RuntimeException('Could not save image.');
        return self::DIR . '/' . $name;
    }
    /** True only when the stored path points to a file that is really there. */
    public static function exists(?string $path): bool {
        return !empty($path) && is_file(dirname(__DIR__, 2) . '/public/' . $path);
    }
    /** Delete a stored image; only paths that look exactly like ours are touched. */
    public static function remove(?string $path): void {
        if (!$path || !preg_match('#^uploads/produce/[a-f0-9]{32}\.(jpg|png|webp)$#', $path)) return;
        $file = dirname(__DIR__, 2) . '/public/' . $path;
        if (is_file($file)) @unlink($file);
    }
}
