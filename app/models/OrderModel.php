<?php
/**
 * Orders: create (with stock checks inside one transaction), read for the
 * confirmation / status / lookup pages, and rebuild a cart for "order again".
 */

declare(strict_types=1);

final class OrderModel
{
    public const STATUS_FLOW = ['received', 'confirmed', 'preparing', 'ready', 'picked_up', 'paid', 'completed'];

    /**
     * @param array{name:string, phone:string, fulfilment:string, address:string} $customer
     * @throws RuntimeException when a line is sold out or the cart is empty
     */
    public static function create(array $customer, array $cart): array
    {
        $pdo = db();

        if ($cart['lines'] === []) {
            throw new RuntimeException('Your cart is empty.');
        }

        $fee = CartModel::deliveryFee($customer['fulfilment']);
        if ($customer['fulfilment'] === 'delivery' && trim($customer['address']) === '') {
            throw new RuntimeException('A delivery address is required for a delivery order.');
        }

        $pdo->beginTransaction();
        try {
            // re-check stock inside the transaction, never trust the session
            $check = $pdo->prepare('SELECT name, quantity_remaining, is_available FROM menu_items WHERE id = :id');
            foreach ($cart['lines'] as $line) {
                $check->execute([':id' => $line['id']]);
                $row = $check->fetch();
                if (!$row || (int) $row['is_available'] !== 1 || (int) $row['quantity_remaining'] < $line['qty']) {
                    throw new RuntimeException('Sorry, ' . ($row['name'] ?? 'a dish') . ' is no longer available in that quantity.');
                }
            }

            $subtotal = (int) $cart['subtotal'];
            $total = $subtotal + $fee;

            $insert = $pdo->prepare(
                'INSERT INTO orders (order_number, customer_name, phone, fulfilment, address,
                                     subtotal_cents, delivery_fee_cents, total_cents, status, payment_status)
                 VALUES (:num, :name, :phone, :fulfil, :address, :sub, :fee, :total, :status, :pay)'
            );
            $insert->execute([
                ':num' => 'PENDING',
                ':name' => $customer['name'],
                ':phone' => $customer['phone'],
                ':fulfil' => $customer['fulfilment'],
                ':address' => $customer['address'],
                ':sub' => $subtotal,
                ':fee' => $fee,
                ':total' => $total,
                ':status' => 'received',
                ':pay' => 'unpaid',
            ]);
            $orderId = (int) $pdo->lastInsertId();
            $number = 'NZ-' . (1000 + $orderId);
            $pdo->prepare('UPDATE orders SET order_number = :n WHERE id = :id')
                ->execute([':n' => $number, ':id' => $orderId]);

            $lineStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, item_id, item_name, unit_price_cents, quantity, line_total_cents)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stockStmt = $pdo->prepare('UPDATE menu_items SET quantity_remaining = quantity_remaining - :q WHERE id = :id');
            $soldOut = $pdo->prepare('UPDATE menu_items SET is_available = 0 WHERE id = :id AND quantity_remaining <= 0');

            foreach ($cart['lines'] as $line) {
                $lineStmt->execute([$orderId, $line['id'], $line['name'], $line['price_cents'], $line['qty'], $line['line_total_cents']]);
                $stockStmt->execute([':q' => $line['qty'], ':id' => $line['id']]);
                $soldOut->execute([':id' => $line['id']]);
            }

            $pdo->commit();
            return ['id' => $orderId, 'number' => $number];
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByNumber(string $number): ?array
    {
        $stmt = db()->prepare('SELECT * FROM orders WHERE order_number = :n');
        $stmt->execute([':n' => $number]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function items(int $orderId): array
    {
        $stmt = db()->prepare('SELECT * FROM order_items WHERE order_id = :id ORDER BY id');
        $stmt->execute([':id' => $orderId]);
        return $stmt->fetchAll();
    }

    /** Mark the simulated payment. Status stays with the staff workflow. */
    public static function markPaid(int $id): void
    {
        db()->prepare("UPDATE orders SET payment_status = 'paid', updated_at = datetime('now') WHERE id = :id")
            ->execute([':id' => $id]);
    }


    /* ---------------- staff side ---------------- */

    /** Open orders for the kitchen board, oldest first. */
    public static function queue(): array
    {
        return db()->query(
            "SELECT o.*, (SELECT COUNT(*) FROM order_items i WHERE i.order_id = o.id) AS line_count
               FROM orders o
              WHERE o.status IN ('received', 'confirmed', 'preparing', 'ready')
              ORDER BY o.placed_at ASC"
        )->fetchAll();
    }

    public static function all(string $statusFilter = ''): array
    {
        if ($statusFilter !== '') {
            $stmt = db()->prepare('SELECT * FROM orders WHERE status = :s ORDER BY placed_at DESC');
            $stmt->execute([':s' => $statusFilter]);
            return $stmt->fetchAll();
        }
        return db()->query('SELECT * FROM orders ORDER BY placed_at DESC')->fetchAll();
    }

    /** One step forward only: the button must never skip a state. */
    public static function advance(int $orderId): array
    {
        $order = self::find($orderId);
        if ($order === null) {
            throw new RuntimeException('Order not found.');
        }
        $flow = ['received', 'confirmed', 'preparing', 'ready', 'picked_up', 'completed'];
        $current = (string) $order['status'];
        $index = array_search($current, $flow, true);
        if ($index === false || $index === count($flow) - 1) {
            throw new RuntimeException('This order cannot move forward from ' . $current . '.');
        }
        if ($flow[$index + 1] === 'completed' && $order['payment_status'] !== 'paid') {
            throw new RuntimeException('An order must be paid before it can be completed.');
        }
        $next = $flow[$index + 1];
        db()->prepare("UPDATE orders SET status = :s, updated_at = datetime('now') WHERE id = :id")
            ->execute([':s' => $next, ':id' => $orderId]);
        return ['from' => $current, 'to' => $next];
    }

    /** Cancel (only before the kitchen finishes) and put the stock back. */
    public static function cancel(int $orderId): void
    {
        $pdo = db();
        $order = self::find($orderId);
        if ($order === null) {
            throw new RuntimeException('Order not found.');
        }
        if (!in_array($order['status'], ['received', 'confirmed', 'preparing'], true)) {
            throw new RuntimeException('An order can only be cancelled before it is ready.');
        }

        $pdo->beginTransaction();
        try {
            $lines = self::items($orderId);
            $restock = $pdo->prepare('UPDATE menu_items SET quantity_remaining = quantity_remaining + :q, is_available = 1 WHERE id = :id');
            foreach ($lines as $line) {
                if ($line['item_id'] !== null) {
                    $restock->execute([':q' => (int) $line['quantity'], ':id' => (int) $line['item_id']]);
                }
            }
            $pdo->prepare("UPDATE orders SET status = 'cancelled', payment_status = CASE WHEN payment_status = 'paid' THEN 'refunded' ELSE payment_status END, updated_at = datetime('now') WHERE id = :id")
                ->execute([':id' => $orderId]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Four numbers for the staff dashboard. */
    public static function stats(): array
    {
        $pdo = db();
        $served = (int) $pdo->query(
            "SELECT COALESCE(SUM(total_cents), 0) FROM orders WHERE status IN ('picked_up','paid','completed')"
        )->fetchColumn();

        $byDay = $pdo->query(
            "SELECT date(placed_at) AS day, COUNT(*) AS orders, COALESCE(SUM(total_cents),0) AS cents
               FROM orders
              WHERE placed_at >= date('now', '-6 days')
              GROUP BY day ORDER BY day"
        )->fetchAll();

        $top = $pdo->query(
            "SELECT item_name, SUM(quantity) AS qty, SUM(line_total_cents) AS cents
               FROM order_items GROUP BY item_name ORDER BY qty DESC, cents DESC LIMIT 5"
        )->fetchAll();

        $recent = $pdo->query('SELECT * FROM orders ORDER BY placed_at DESC LIMIT 10')->fetchAll();

        return ['served_cents' => $served, 'by_day' => $byDay, 'top' => $top, 'recent' => $recent];
    }

    /** Minutes since the order was placed, used for the LATE flag. */
    public static function minutesOld(array $order): int
    {
        $placed = strtotime((string) $order['placed_at'] . ' UTC');
        return max(0, (int) floor((time() - $placed) / 60));
    }

    /** Steps already reached on the status timeline. */
    public static function timeline(string $status): array
    {
        $order = ['received', 'confirmed', 'preparing', 'ready', 'picked_up', 'completed'];
        $index = array_search($status, $order, true);
        return array_map(static function (string $step, int $i) use ($index, $status): array {
            $done = $index !== false && $i <= $index;
            if ($status === 'paid') {
                $done = $i <= array_search('picked_up', $order, true);
            }
            return ['name' => $step, 'done' => $done, 'current' => $step === $status];
        }, $order, array_keys($order));
    }

    /** Rebuild the session cart from a past order, at today's prices. */
    public static function reorder(int $orderId): int
    {
        $items = self::items($orderId);
        $added = 0;
        foreach ($items as $item) {
            if ($item['item_id'] === null) {
                continue;
            }
            $before = count(CartModel::items());
            CartModel::add((int) $item['item_id'], (int) $item['quantity']);
            if (count(CartModel::items()) > $before || isset(CartModel::items()[(int) $item['item_id']])) {
                $added++;
            }
        }
        return $added;
    }
}
