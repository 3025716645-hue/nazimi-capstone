<?php
declare(strict_types=1);

final class AuthController
{
    public static function showLogin(): void
    {
        render('login', [
            'error' => null,
            'email' => '',
        ], 'Customer login · Nazimi');
    }

    public static function doLogin(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            header('Location: ' . url('login'));
            exit;
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $customer = UserModel::verifyCustomer($email, $password);

        if ($customer === null) {
            http_response_code(401);
            render('login', [
                'error' => 'That email and password did not match an account.',
                'email' => $email,
            ], 'Customer login · Nazimi');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['customer'] = $customer;
        $next = $_SESSION['after_login'] ?? url('menu-db');
        unset($_SESSION['after_login']);
        header('Location: ' . $next);
        exit;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: ' . url(''));
        exit;
    }
}
