<?php
/**
 * The cart lives in the session, so no customer account is needed to start an
 * order. Only item ids and quantities are stored; prices are always read again
 * from the database when the cart or the order is built.
 */

declare(strict_types=1);

final class CartModel
{
    public static function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function add(int $itemId, int $qty = 1): void
    {
        $qty = max(1, min(20, $qty));
        $stmt = db()->prepare('SELECT id, quantity_remaining, is_available FROM menu_items WHERE id = :id');
        $stmt->execute([':id' => $itemId]);
        $row = $stmt->fetch();
        if (!$row || (int) $row['is_available'] !== 1 || (int) $row['quantity_remaining'] < 1) {
            return; // sold out or unknown: nothing is added
        }
        $cart = self::items();
        $current = (int) ($cart[$itemId] ?? 0);
        $cart[$itemId] = min(20, $current + $qty, (int) $row['quantity_remaining']);
        $_SESSION['cart'] = $cart;
    }

    public static function setQty(int $itemId, int $qty): void
    {
        $cart = self::items();
        if ($qty <= 0) {
            unset($cart[$itemId]);
        } else {
            $stmt = db()->prepare('SELECT quantity_remaining FROM menu_items WHERE id = :id');
            $stmt->execute([':id' => $itemId]);
            $stock = (int) ($stmt->fetchColumn() ?: 0);
            $cart[$itemId] = max(1, min($qty, $stock, 20));
        }
        $_SESSION['cart'] = $cart;
    }

    public static function remove(int $itemId): void
    {
        $cart = self::items();
        unset($cart[$itemId]);
        $_SESSION['cart'] = $cart;
    }

    public static function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    /**
     * Cart lines joined with live dish data.
     * @return array{lines: array<int, array<string, mixed>>, subtotal: int, count: int}
     */
    public static function detail(): array
    {
        $cart = self::items();
        if ($cart === []) {
            return ['lines' => [], 'subtotal' => 0, 'count' => 0];
        }

        $ids = array_map('intval', array_keys($cart));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = db()->prepare(
            "SELECT id, name, price_cents, image_path, quantity_remaining, is_available
               FROM menu_items WHERE id IN ($placeholders)"
        );
        $stmt->execute($ids);

        $lines = [];
        $subtotal = 0;
        $count = 0;
        foreach ($stmt->fetchAll() as $row) {
            $qty = (int) $cart[$row['id']];
            $lineTotal = (int) $row['price_cents'] * $qty;
            $subtotal += $lineTotal;
            $count += $qty;
            $row['qty'] = $qty;
            $row['line_total_cents'] = $lineTotal;
            $row['available'] = MenuModel::isAvailable($row);
            $lines[] = $row;
        }
        usort($lines, static fn ($a, $b) => strcmp($a['name'], $b['name']));

        return ['lines' => $lines, 'subtotal' => $subtotal, 'count' => $count];
    }

    public static function deliveryFee(string $fulfilment): int
    {
        return $fulfilment === 'delivery' ? DELIVERY_FEE_CENTS : 0;
    }
}
