<?php
/**
 * Front controller. Every page request enters here, the route value is checked
 * against a whitelist, and the matching controller renders a view.
 */

declare(strict_types=1);

require __DIR__ . '/../app/config.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
session_start();

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/view.php';
require __DIR__ . '/../app/models/MenuModel.php';
require __DIR__ . '/../app/models/UserModel.php';
require __DIR__ . '/../app/models/CartModel.php';
require __DIR__ . '/../app/models/OrderModel.php';
require __DIR__ . '/../app/models/SupportModel.php';
require __DIR__ . '/../app/lib/BigModel.php';
require __DIR__ . '/../app/controllers/HomeController.php';
require __DIR__ . '/../app/controllers/MenuController.php';
require __DIR__ . '/../app/controllers/AuthController.php';
require __DIR__ . '/../app/controllers/CartController.php';
require __DIR__ . '/../app/controllers/OrderController.php';
require __DIR__ . '/../app/controllers/SupportController.php';
require __DIR__ . '/../app/controllers/StaffController.php';
require __DIR__ . '/../app/controllers/ChatController.php';

$route = isset($_GET['route']) ? (string) $_GET['route'] : '';

switch ($route) {
    case '':
    case 'home':
        HomeController::index();
        break;

    case 'menu':
        MenuController::fromArray();
        break;

    case 'menu-db':
        MenuController::fromDatabase();
        break;

    case 'login':
        AuthController::showLogin();
        break;

    case 'login-submit':
        AuthController::doLogin();
        break;

    case 'logout':
        AuthController::logout();
        break;

    /* ---- assistant ---- */
    case 'chat':
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            ChatController::ask();
        } else {
            ChatController::show();
        }
        break;
    case 'chat-allergen':
        ChatController::allergen();
        break;

    /* ---- ordering ---- */
    case 'cart':
        CartController::show();
        break;
    case 'cart-add':
        CartController::add();
        break;
    case 'cart-update':
        CartController::update();
        break;
    case 'cart-remove':
        CartController::remove();
        break;
    case 'checkout':
        OrderController::checkout();
        break;
    case 'checkout-submit':
        OrderController::submitCheckout();
        break;
    case 'confirmation':
        OrderController::confirmation();
        break;
    case 'payment':
        OrderController::payment();
        break;
    case 'payment-submit':
        OrderController::submitPayment();
        break;
    case 'thankyou':
        OrderController::thankyou();
        break;
    case 'status':
        OrderController::status();
        break;
    case 'lookup':
        OrderController::lookupForm();
        break;
    case 'lookup-submit':
        OrderController::lookupSubmit();
        break;
    case 'reorder':
        OrderController::reorder();
        break;
    case 'support-submit':
        SupportController::submit();
        break;

    /* ---- staff ---- */
    case 'staff/overview':
        StaffController::overview();
        break;
    case 'staff/inventory':
        StaffController::inventory();
        break;
    case 'staff/inventory-update':
        StaffController::updateStock();
        break;
    case 'staff/kitchen':
        StaffController::kitchen();
        break;
    case 'staff/orders':
        StaffController::orders();
        break;
    case 'staff/orders/detail':
        StaffController::orderDetail();
        break;
    case 'staff/order-advance':
        StaffController::advance();
        break;
    case 'staff/order-cancel':
        StaffController::cancel();
        break;
    case 'staff/logout':
        StaffController::logout();
        break;

    default:
        http_response_code(404);
        render('not-found', ['route' => $route], 'Page not found · Nazimi');
}
