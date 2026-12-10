<?php
declare(strict_types=1);

// php -S router: let the built-in server serve real static files (css/js) itself.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file) && realpath($file) !== __FILE__) return false;
}

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require __DIR__ . '/../src/Support/autoload.php';

\App\Support\ErrorHandler::register();
\App\Support\Security::headers();

use App\Controllers\{HomeController, AuthController, ProduceController, FarmerController, OrderController, PaymentController};
use App\Controllers\Api\{ProduceApiController, DashboardApiController};

$path = \App\Support\Url::path();

match (true) {
    $path === '/'                        => (new HomeController())->index(),
    // auth
    $path === '/register.php'            => (new AuthController())->registerForm(),
    $path === '/process-registration.php'=> (new AuthController())->register(),
    $path === '/login.php'               => (new AuthController())->loginForm(),
    $path === '/process-login.php'       => (new AuthController())->login(),
    $path === '/logout.php'              => (new AuthController())->logout(),
    // produce (full CRUD)
    $path === '/produce.php'             => (new ProduceController())->index(),
    $path === '/produce-show.php'        => (new ProduceController())->show(),
    $path === '/produce-form.php'        => (new ProduceController())->form(),
    $path === '/produce-save.php'        => (new ProduceController())->save(),
    $path === '/produce-delete.php'      => (new ProduceController())->delete(),
    // farmers (full CRUD)
    $path === '/farmers.php'             => (new FarmerController())->index(),
    $path === '/farmer-form.php'         => (new FarmerController())->form(),
    $path === '/farmer-save.php'         => (new FarmerController())->save(),
    $path === '/farmer-delete.php'       => (new FarmerController())->delete(),
    // orders (create + read + status update)
    $path === '/orders.php'              => (new OrderController())->index(),
    $path === '/order-save.php'          => (new OrderController())->save(),
    $path === '/order-status.php'        => (new OrderController())->status(),
    // payments / proof of payment (simulated)
    $path === '/payments.php'            => (new PaymentController())->index(),
    $path === '/payment.php'             => (new PaymentController())->form(),
    $path === '/payment-save.php'        => (new PaymentController())->save(),
    $path === '/receipt.php'             => (new PaymentController())->receipt(),
    $path === '/receipt-download.php'    => (new PaymentController())->download(),
    // JSON API
    $path === '/api/produce'             => (new ProduceApiController())->index(),
    $path === '/api/produce/delete'      => (new ProduceApiController())->delete(),
    $path === '/api/dashboard'           => (new DashboardApiController())->index(),
    default                              => (function () { http_response_code(404); echo 'Not found'; })(),
};
