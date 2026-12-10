<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\Farmer;
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, Response, View};
final class FarmerController {
    public function index(): void {
        View::render('farmers/index', ['title' => 'Farmers', 'farmers' => Farmer::all(),
            'success' => Flash::get('success'), 'errors' => Flash::get('errors') ?? []]);
    }
    public function form(): void {
        Auth::require('farmer', 'admin');
        $id = (int)($_GET['id'] ?? 0);
        $f = $id ? Farmer::find($id) : (Auth::is('farmer') ? Farmer::findByUser(Auth::id()) : null);
        if ($id && !$f) { http_response_code(404); exit('Not found'); }
        if ($f && !Auth::is('admin') && (int)$f['user_id'] !== Auth::id()) { http_response_code(403); exit('Forbidden'); }
        if (!$f && Auth::is('admin')) { Flash::set('errors', ['Farmer profiles are created by farmers themselves.']); Response::redirect('/farmers.php'); }
        View::render('farmers/form', ['title' => $f ? 'Edit farmer profile' : 'Create farmer profile', 'f' => $f,
            'errors' => Flash::get('errors') ?? [], 'success' => Flash::get('success'),
            'old' => fn(string $k, string $d = '') => Flash::old($k, $d)]);
        Flash::clearOld();
    }
    public function save(): void {
        Auth::require('farmer', 'admin');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/farmers.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        [$d, $errors] = Validator::farmer($_POST);
        if ($errors) {
            Flash::set('errors', array_values($errors)); $_SESSION['_old'] = $_POST;
            Response::redirect($id ? "/farmer-form.php?id={$id}" : '/farmer-form.php');
        }
        if ($id) {
            $f = Farmer::find($id);
            if (!$f || (!Auth::is('admin') && (int)$f['user_id'] !== Auth::id())) { http_response_code(403); exit('Forbidden'); }
            Farmer::update($id, $d); Flash::set('success', 'Profile updated.');
        } else {
            if (Auth::is('admin') || Farmer::findByUser(Auth::id())) { http_response_code(403); exit('Forbidden'); }
            Farmer::create($d + ['user_id' => Auth::id()]); Flash::set('success', 'Profile created. You can now add produce.');
        }
        Response::redirect('/farmers.php');
    }
    public function delete(): void {
        Auth::require('admin');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/farmers.php');
        Csrf::require();
        try { Farmer::delete((int)($_POST['id'] ?? 0)); Flash::set('success', 'Farmer deleted.'); }
        catch (\PDOException $e) { Flash::set('errors', ['Cannot delete: this farmer\'s produce has orders.']); }
        Response::redirect('/farmers.php');
    }
}
