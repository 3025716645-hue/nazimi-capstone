<?php
declare(strict_types=1);

final class StaffController
{
    /** Every staff page calls this first. */
    private static function guard(): array
    {
        if (empty($_SESSION['staff'])) {
            header('Location: staff_login.php?denied=1');
            exit;
        }
        return $_SESSION['staff'];
    }

    public static function overview(): void
    {
        $staff = self::guard();
        render('staff/overview', [
            'staff' => $staff,
            'stats' => OrderModel::stats(),
            'queue' => OrderModel::queue(),
        ], 'Staff overview · Nazimi', 'layout-staff');
    }

    public static function inventory(): void
    {
        $staff = self::guard();
        render('staff/inventory', [
            'staff' => $staff,
            'items' => MenuModel::inventory(),
            'flash' => $_SESSION['staff_flash'] ?? null,
            'error' => $_SESSION['staff_error'] ?? null,
        ], 'Inventory · Nazimi staff', 'layout-staff');
        unset($_SESSION['staff_flash'], $_SESSION['staff_error']);
    }

    public static function updateStock(): void
    {
        self::guard();
        $itemId = (int) ($_POST['item_id'] ?? 0);
        $qty = filter_var($_POST['quantity_remaining'] ?? '', FILTER_VALIDATE_INT);

        if ($itemId < 1 || $qty === false) {
            $_SESSION['staff_error'] = 'Enter a whole number for the stock quantity.';
        } else {
            try {
                $value = MenuModel::updateStock($itemId, (int) $qty);
                $_SESSION['staff_flash'] = 'Stock updated to ' . $value . '.';
            } catch (Throwable $e) {
                $_SESSION['staff_error'] = $e->getMessage();
            }
        }
        header('Location: ' . url('staff/inventory'));
        exit;
    }

    public static function kitchen(): void
    {
        $staff = self::guard();
        $rows = [];
        foreach (OrderModel::queue() as $order) {
            $minutes = OrderModel::minutesOld($order);
            $order['minutes_old'] = $minutes;
            // the LATE flag belongs to orders the kitchen has not acknowledged yet
            $order['is_late'] = $order['status'] === 'received' && $minutes >= 10;
            $order['items'] = OrderModel::items((int) $order['id']);
            $rows[] = $order;
        }
        render('staff/kitchen', [
            'staff' => $staff,
            'orders' => $rows,
            'flash' => $_SESSION['staff_flash'] ?? null,
            'error' => $_SESSION['staff_error'] ?? null,
        ], 'Kitchen queue · Nazimi staff', 'layout-staff');
        unset($_SESSION['staff_flash'], $_SESSION['staff_error']);
    }

    public static function advance(): void
    {
        self::guard();
        $id = (int) ($_POST['order_id'] ?? 0);
        $back = (string) ($_POST['back'] ?? url('staff/kitchen'));
        try {
            $move = OrderModel::advance($id);
            $_SESSION['staff_flash'] = 'Order moved from ' . $move['from'] . ' to ' . $move['to'] . '.';
        } catch (Throwable $e) {
            $_SESSION['staff_error'] = $e->getMessage();
        }
        header('Location: ' . $back);
        exit;
    }

    public static function cancel(): void
    {
        self::guard();
        $id = (int) ($_POST['order_id'] ?? 0);
        $back = (string) ($_POST['back'] ?? url('staff/orders'));
        try {
            OrderModel::cancel($id);
            $_SESSION['staff_flash'] = 'Order cancelled and the stock was put back.';
        } catch (Throwable $e) {
            $_SESSION['staff_error'] = $e->getMessage();
        }
        header('Location: ' . $back);
        exit;
    }

    public static function orders(): void
    {
        $staff = self::guard();
        $filter = (string) ($_GET['status'] ?? '');
        render('staff/orders', [
            'staff' => $staff,
            'orders' => OrderModel::all($filter),
            'filter' => $filter,
            'statuses' => ['received', 'confirmed', 'preparing', 'ready', 'picked_up', 'paid', 'completed', 'cancelled', 'refunded'],
            'flash' => $_SESSION['staff_flash'] ?? null,
            'error' => $_SESSION['staff_error'] ?? null,
        ], 'Orders · Nazimi staff', 'layout-staff');
        unset($_SESSION['staff_flash'], $_SESSION['staff_error']);
    }

    public static function orderDetail(): void
    {
        $staff = self::guard();
        $id = (int) ($_GET['id'] ?? 0);
        $order = $id > 0 ? OrderModel::find($id) : null;
        if ($order === null) {
            http_response_code(404);
            render('not-found', [], 'Order not found · Nazimi', 'layout-staff');
            exit;
        }
        render('staff/order-detail', [
            'staff' => $staff,
            'order' => $order,
            'items' => OrderModel::items($id),
            'minutes' => OrderModel::minutesOld($order),
            'flash' => $_SESSION['staff_flash'] ?? null,
            'error' => $_SESSION['staff_error'] ?? null,
        ], 'Order ' . $order['order_number'] . ' · Nazimi staff', 'layout-staff');
        unset($_SESSION['staff_flash'], $_SESSION['staff_error']);
    }

    public static function logout(): void
    {
        unset($_SESSION['staff']);
        header('Location: staff_login.php');
        exit;
    }
}
