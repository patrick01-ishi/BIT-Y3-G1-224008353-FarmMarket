<?php
declare(strict_types=1);
namespace App\Controllers\Api;
use App\Controllers\ProduceController;
use App\Models\Produce;
use App\Support\{Auth, Csrf, Response, Upload};
final class ProduceApiController {
    public function index(): void {
        $rows = Produce::all(trim((string)($_GET['q'] ?? '')));
        foreach ($rows as &$r) { unset($r['farmer_id']); if (!Upload::exists($r['image_path'])) $r['image_path'] = null; }
        Response::json(['ok' => true, 'data' => ['produce' => $rows]]);
    }
    public function delete(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::json(['ok' => false, 'error' => 'POST only'], 405);
        Auth::require('farmer', 'admin');
        if (!Csrf::check($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) Response::json(['ok' => false, 'error' => 'Invalid CSRF token'], 419);
        $in = json_decode(file_get_contents('php://input') ?: '[]', true) ?: [];
        $id = (int)($in['id'] ?? 0);
        if ($id <= 0) Response::json(['ok' => false, 'error' => 'Invalid id'], 422);
        $p = Produce::find($id);
        if (!$p || !ProduceController::canManage($p)) Response::json(['ok' => false, 'error' => 'Forbidden'], 403);
        try { Produce::delete($id); Upload::remove($p['image_path']); } catch (\PDOException $e) {
            Response::json(['ok' => false, 'error' => 'Produce has orders; set it unavailable instead.'], 409);
        }
        Response::json(['ok' => true, 'data' => ['id' => $id]]);
    }
}
