<?php
declare(strict_types=1);

final class OrderController
{
    public static function checkout(): void
    {
        $cart = CartModel::detail();
        if ($cart['lines'] === []) {
            header('Location: ' . url('menu'));
            exit;
        }
        render('checkout', [
            'cart' => $cart,
            'errors' => [],
            'old' => ['name' => '', 'phone' => '', 'fulfilment' => 'pickup', 'address' => ''],
        ], 'Checkout · Nazimi');
    }

    public static function submitCheckout(): void
    {
        $cart = CartModel::detail();
        $old = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'fulfilment' => (($_POST['fulfilment'] ?? 'pickup') === 'delivery') ? 'delivery' : 'pickup',
            'address' => trim((string) ($_POST['address'] ?? '')),
        ];

        $errors = [];
        if (mb_strlen($old['name']) < 2) {
            $errors[] = 'Please enter the name for the order.';
        }
        if (!preg_match('/^[0-9 +()-]{8,20}$/', $old['phone'])) {
            $errors[] = 'Please enter a contact phone number (8 to 20 digits).';
        }
        if ($old['fulfilment'] === 'delivery' && mb_strlen($old['address']) < 6) {
            $errors[] = 'A street address is required for a delivery order.';
        }
        if ($cart['lines'] === []) {
            $errors[] = 'Your cart is empty.';
        }

        if ($errors !== []) {
            http_response_code(422);
            render('checkout', ['cart' => $cart, 'errors' => $errors, 'old' => $old], 'Checkout · Nazimi');
            return;
        }

        try {
            $order = OrderModel::create($old, $cart);
        } catch (Throwable $e) {
            http_response_code(409);
            render('checkout', ['cart' => CartModel::detail(), 'errors' => [$e->getMessage()], 'old' => $old], 'Checkout · Nazimi');
            return;
        }

        CartModel::clear();
        $_SESSION['last_order'] = $order;
        header('Location: ' . url('confirmation', ['id' => $order['id']]));
        exit;
    }

    public static function confirmation(): void
    {
        $order = self::orderOr404();
        render('confirmation', [
            'order' => $order,
            'items' => OrderModel::items((int) $order['id']),
        ], 'Order received · Nazimi');
    }

    public static function payment(): void
    {
        $order = self::orderOr404();
        render('payment', [
            'order' => $order,
            'items' => OrderModel::items((int) $order['id']),
            'error' => null,
        ], 'Payment · Nazimi');
    }

    public static function submitPayment(): void
    {
        $order = self::orderOr404();
        $card = preg_replace('/\s+/', '', (string) ($_POST['card'] ?? ''));
        $name = trim((string) ($_POST['card_name'] ?? ''));

        // A simulated payment: card data is validated for shape only and never stored.
        if (!preg_match('/^[0-9]{15,16}$/', (string) $card) || mb_strlen($name) < 2) {
            http_response_code(422);
            render('payment', [
                'order' => $order,
                'items' => OrderModel::items((int) $order['id']),
                'error' => 'Enter a 15 or 16 digit card number and the name on the card.',
            ], 'Payment · Nazimi');
            return;
        }

        OrderModel::markPaid((int) $order['id']);
        header('Location: ' . url('thankyou', ['id' => $order['id']]));
        exit;
    }

    public static function thankyou(): void
    {
        $order = self::orderOr404();
        render('thankyou', [
            'order' => $order,
            'items' => OrderModel::items((int) $order['id']),
        ], 'Thank you · Nazimi');
    }

    public static function status(): void
    {
        $order = self::orderOr404();
        render('status', [
            'order' => $order,
            'items' => OrderModel::items((int) $order['id']),
            'timeline' => OrderModel::timeline((string) $order['status']),
        ], 'Order status · Nazimi');
    }

    public static function lookupForm(): void
    {
        render('lookup', ['error' => null, 'number' => '', 'phone' => ''], 'Find your order · Nazimi');
    }

    public static function lookupSubmit(): void
    {
        $number = strtoupper(trim((string) ($_POST['number'] ?? '')));
        $phone = trim((string) ($_POST['phone'] ?? ''));

        $order = OrderModel::findByNumber($number);
        $digits = preg_replace('/\D/', '', (string) $phone);
        $stored = preg_replace('/\D/', '', (string) ($order['phone'] ?? ''));

        if ($order === null || $digits === '' || substr($stored, -4) !== substr($digits, -4)) {
            http_response_code(404);
            render('lookup', [
                'error' => 'No order matched that number and phone ending.',
                'number' => $number,
                'phone' => $phone,
            ], 'Find your order · Nazimi');
            return;
        }

        header('Location: ' . url('status', ['id' => $order['id']]));
        exit;
    }

    public static function reorder(): void
    {
        $order = self::orderOr404();
        $added = OrderModel::reorder((int) $order['id']);
        $_SESSION['flash'] = $added > 0
            ? 'We put the available dishes from ' . $order['order_number'] . ' back in your cart at today\'s prices.'
            : 'None of those dishes are available today.';
        header('Location: ' . url('cart'));
        exit;
    }

    private static function orderOr404(): array
    {
        $id = (int) ($_GET['id'] ?? 0);
        $order = $id > 0 ? OrderModel::find($id) : null;
        if ($order === null) {
            http_response_code(404);
            render('not-found', [], 'Order not found · Nazimi');
            exit;
        }
        return $order;
    }
}
