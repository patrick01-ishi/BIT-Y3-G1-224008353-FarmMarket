<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\{Farmer, Produce};
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, Response, Upload, View};
final class ProduceController {
    /** Admin can manage everything; a farmer only their own produce. */
    public static function canManage(array $p): bool {
        return Auth::is('admin') || (Auth::is('farmer') && (int)$p['farmer_user_id'] === Auth::id());
    }
    public function index(): void {
        $q = trim((string)($_GET['q'] ?? ''));
        View::render('produce/index', [
            'title' => 'Produce', 'produce' => Produce::all($q), 'q' => $q,
            'success' => Flash::get('success'), 'errors' => Flash::get('errors') ?? [],
        ]);
    }
    public function show(): void {
        $p = Produce::find((int)($_GET['id'] ?? 0));
        if (!$p) { http_response_code(404); exit('Not found'); }
        View::render('produce/show', ['title' => $p['name'], 'p' => $p, 'errors' => Flash::get('errors') ?? [],
            'old' => fn(string $k, string $d = '') => Flash::old($k, $d), 'success' => Flash::get('success')]);
        Flash::clearOld();
    }
    public function form(): void {
        Auth::require('farmer', 'admin');
        $id = (int)($_GET['id'] ?? 0);
        $p = $id ? Produce::find($id) : null;
        if ($id && !$p) { http_response_code(404); exit('Not found'); }
        if ($p && !self::canManage($p)) { http_response_code(403); exit('Forbidden'); }
        if (!$id && Auth::is('farmer') && !Farmer::findByUser(Auth::id())) {
            Flash::set('errors', ['Create your farmer profile first.']);
            Response::redirect('/farmer-form.php');
        }
        View::render('produce/form', [
            'title' => $p ? 'Edit produce' : 'New produce', 'p' => $p,
            'errors' => Flash::get('errors') ?? [], 'old' => fn(string $k, string $d = '') => Flash::old($k, $d),
        ]);
        Flash::clearOld();
    }
    public function save(): void {
        Auth::require('farmer', 'admin');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/produce.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        [$d, $errors] = Validator::produce($_POST);
        $existing = $id ? Produce::find($id) : null;
        if ($id && (!$existing || !self::canManage($existing))) { http_response_code(403); exit('Forbidden'); }
        $file = $_FILES['image'] ?? null;
        if ($imgErr = Upload::check($file)) $errors['image'] = $imgErr;
        if ($errors) {
            Flash::set('errors', array_values($errors));
            $_SESSION['_old'] = $_POST;
            Response::redirect($id ? "/produce-form.php?id={$id}" : '/produce-form.php');
        }
        $newImg = Upload::has($file) ? Upload::store($file) : null;
        if ($id) {
            Produce::update($id, $d);
            if ($newImg) { Upload::remove($existing['image_path']); Produce::setImage($id, $newImg); }
            elseif (!empty($_POST['remove_image'])) { Upload::remove($existing['image_path']); Produce::setImage($id, null); }
            Flash::set('success', 'Produce updated.');
        } else {
            $farmer = Farmer::findByUser(Auth::id());
            if (!$farmer) { Upload::remove($newImg); Flash::set('errors', ['Only farmers with a profile can add produce.']); Response::redirect('/farmer-form.php'); }
            Produce::create($d + ['farmer_id' => (int)$farmer['farmer_id'], 'image_path' => $newImg]);
            Flash::set('success', 'Produce added.');
        }
        Response::redirect('/produce.php');
    }
    public function delete(): void {
        Auth::require('farmer', 'admin');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/produce.php');
        Csrf::require();
        $p = Produce::find((int)($_POST['id'] ?? 0));
        if (!$p || !self::canManage($p)) { http_response_code(403); exit('Forbidden'); }
        try { Produce::delete((int)$p['produce_id']); Upload::remove($p['image_path']); Flash::set('success', 'Produce deleted.'); }
        catch (\PDOException $e) { Flash::set('errors', ['Cannot delete: this produce has orders. Set it unavailable instead.']); }
        Response::redirect('/produce.php');
    }
}
