<?php
declare(strict_types=1);

final class CartController
{
    public static function show(): void
    {
        $cart = CartModel::detail();
        render('cart', [
            'cart' => $cart,
            'fee' => CartModel::deliveryFee('pickup'),
        ], 'Your order · Nazimi');
    }

    public static function add(): void
    {
        $id = (int) ($_POST['item_id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 1);
        if ($id > 0) {
            CartModel::add($id, $qty);
        }
        $back = (string) ($_POST['back'] ?? url('menu'));
        header('Location: ' . $back);
        exit;
    }

    public static function update(): void
    {
        $id = (int) ($_POST['item_id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 0);
        if ($id > 0) {
            CartModel::setQty($id, $qty);
        }
        header('Location: ' . url('cart'));
        exit;
    }

    public static function remove(): void
    {
        $id = (int) ($_POST['item_id'] ?? 0);
        if ($id > 0) {
            CartModel::remove($id);
        }
        header('Location: ' . url('cart'));
        exit;
    }
}
