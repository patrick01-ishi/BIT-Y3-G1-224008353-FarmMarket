<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\{Farmer, Order};
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, Response, View};
final class OrderController {
    public function index(): void {
        Auth::require();
        if (Auth::is('admin')) $orders = Order::everything();
        elseif (Auth::is('farmer')) { $f = Farmer::findByUser(Auth::id()); $orders = $f ? Order::forFarmer((int)$f['farmer_id']) : []; }
        else $orders = Order::forBuyer(Auth::id());
        View::render('orders/index', ['title' => 'Orders', 'orders' => $orders,
            'success' => Flash::get('success'), 'errors' => Flash::get('errors') ?? []]);
    }
    public function save(): void {
        Auth::require('buyer');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/produce.php');
        Csrf::require();
        [$d, $errors] = Validator::order($_POST);
        $back = '/produce-show.php?id=' . $d['produce_id'];
        if (!$errors) {
            try { Order::place($d['produce_id'], Auth::id(), $d['quantity_kg']); }
            catch (\RuntimeException $e) { $errors['stock'] = $e->getMessage(); }
        }
        if ($errors) { Flash::set('errors', array_values($errors)); $_SESSION['_old'] = $_POST; Response::redirect($back); }
        Flash::set('success', 'Order placed (payment is simulated).');
        Response::redirect('/orders.php');
    }
    public function status(): void {
        Auth::require('buyer', 'farmer', 'admin');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/orders.php');
        Csrf::require();
        $o = Order::find((int)($_POST['id'] ?? 0));
        $new = (string)($_POST['status'] ?? '');
        if (!$o) { http_response_code(404); exit('Not found'); }
        $allowed = [
            'Pending'   => ['Confirmed', 'Cancelled'],
            'Confirmed' => ['Delivered', 'Cancelled'],
        ][$o['status']] ?? [];
        $isSeller = Auth::is('admin') || (Auth::is('farmer') && ($f = Farmer::findByUser(Auth::id())) && (int)$f['farmer_id'] === (int)$o['farmer_id']);
        $isBuyer = Auth::is('buyer') && (int)$o['buyer_id'] === Auth::id();
        if ($isBuyer && !($new === 'Cancelled' && $o['status'] === 'Pending')) $isBuyer = false;
        if (!($isSeller || $isBuyer)) { http_response_code(403); exit('Forbidden'); }
        if (!in_array($new, $allowed, true)) { Flash::set('errors', ['Invalid status change.']); Response::redirect('/orders.php'); }
        Order::setStatus((int)$o['order_id'], $new);
        Flash::set('success', "Order #{$o['order_id']} is now {$new}.");
        Response::redirect('/orders.php');
    }
}
