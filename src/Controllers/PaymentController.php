<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\{Farmer, Order, Payment};
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, Response, View};
final class PaymentController {
    /** List of proofs of payment (the dashboard icon points here). */
    public function index(): void {
        Auth::require();
        $payments = Payment::visibleTo(Auth::role(), Auth::id());
        View::render('payments/index', ['title' => 'Proof of payment', 'payments' => $payments,
            'summary' => Payment::summary(Auth::role(), Auth::id()),
            'success' => Flash::get('success'), 'errors' => Flash::get('errors') ?? []]);
    }
    /** "Pay now" page for one of the buyer's own unpaid orders. */
    public function form(): void {
        Auth::require('buyer');
        $o = Order::find((int)($_GET['order'] ?? 0));
        if (!$o) { http_response_code(404); exit('Not found'); }
        if ((int)$o['buyer_id'] !== Auth::id()) { http_response_code(403); exit('Forbidden'); }
        if (!empty($o['payment_id'])) { Flash::set('success', 'This order is already paid.'); Response::redirect('/receipt.php?id=' . (int)$o['order_id']); }
        if ($o['status'] === 'Cancelled') { Flash::set('errors', ['A cancelled order cannot be paid.']); Response::redirect('/orders.php'); }
        View::render('payments/form', ['title' => 'Pay for order #' . (int)$o['order_id'], 'o' => $o,
            'errors' => Flash::get('errors') ?? [], 'old' => fn(string $k, string $d = '') => Flash::old($k, $d),
            'scripts' => [url('/assets/js/payments.js')]]);
        Flash::clearOld();
    }
    public function save(): void {
        Auth::require('buyer');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/orders.php');
        Csrf::require();
        $orderId = (int)($_POST['order_id'] ?? 0);
        $o = Order::find($orderId);
        if (!$o) { http_response_code(404); exit('Not found'); }
        if ((int)$o['buyer_id'] !== Auth::id()) { http_response_code(403); exit('Forbidden'); }
        [$d, $errors] = Validator::payment($_POST);
        if (!$errors) {
            try { Payment::create($orderId, Auth::id(), $d['method'], $d['payer_phone']); }
            catch (\RuntimeException $e) { $errors['pay'] = $e->getMessage(); }
            catch (\PDOException $e) { $errors['pay'] = 'This order is already paid.'; }
        }
        if ($errors) { Flash::set('errors', array_values($errors)); $_SESSION['_old'] = $_POST; Response::redirect('/payment.php?order=' . $orderId); }
        Flash::set('success', 'Payment received (simulated). Your proof of payment is ready.');
        Response::redirect('/receipt.php?id=' . $orderId);
    }
    /** Loads a payment and enforces who may see it: its buyer, the farmer who sold it, or admin. */
    private function authorised(): array {
        Auth::require();
        $pay = Payment::findByOrder((int)($_GET['id'] ?? 0));
        if (!$pay) { http_response_code(404); exit('Not found'); }
        $ok = Auth::is('admin')
            || (Auth::is('buyer') && (int)$pay['buyer_id'] === Auth::id())
            || (Auth::is('farmer') && (int)$pay['farmer_user_id'] === Auth::id());
        if (!$ok) { http_response_code(403); exit('Forbidden'); }
        return $pay;
    }
    /** On-screen proof of payment: just the receipt (no site header, menu or footer). */
    public function receipt(): void {
        $pay = $this->authorised();
        View::renderStandalone('payments/receipt', ['title' => 'Receipt ' . $pay['reference'], 'pay' => $pay,
            'success' => Flash::get('success')]);
    }
    /** Downloads the receipt as a clean PDF containing only the receipt details. */
    public function download(): void {
        $pay = $this->authorised();
        $pdf = \App\Support\ReceiptPdf::render($pay);
        $name = 'FarmMarket-Receipt-' . preg_replace('/[^A-Za-z0-9-]/', '', (string)$pay['reference']) . '.pdf';
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . strlen($pdf));
        header('X-Content-Type-Options: nosniff');
        echo $pdf;
    }
}
