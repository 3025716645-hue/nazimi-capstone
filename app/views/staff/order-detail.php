<section class="staff-head">
  <p class="eyebrow">Order</p>
  <h1 class="page-title"><?= e($order['order_number']) ?></h1>
  <p class="source-note">
    <span class="pill pill-<?= e($order['status']) ?>"><?= e($order['status']) ?></span>
    <span class="pill pill-pay-<?= e($order['payment_status']) ?>"><?= e($order['payment_status']) ?></span>
    · placed <?= e(date('j M Y, g:i a', strtotime((string) $order['placed_at'] . ' UTC'))) ?>
    · <?= (int) $minutes ?> minutes ago
  </p>
</section>

<div class="panel-grid">
  <div class="panel">
    <h2 class="panel-title">Items</h2>
    <ul class="mini-list">
      <?php foreach ($items as $item): ?>
        <li><span><?= (int) $item['quantity'] ?> × <?= e($item['item_name']) ?></span>
            <span><?= e(money((int) $item['line_total_cents'])) ?></span></li>
      <?php endforeach; ?>
    </ul>
    <dl class="summary-list">
      <div><dt>Subtotal</dt><dd><?= e(money((int) $order['subtotal_cents'])) ?></dd></div>
      <div><dt>Delivery</dt><dd><?= e(money((int) $order['delivery_fee_cents'])) ?></dd></div>
      <div class="summary-total"><dt>Total</dt><dd><?= e(money((int) $order['total_cents'])) ?></dd></div>
    </dl>
  </div>

  <div class="panel">
    <h2 class="panel-title">Customer</h2>
    <p><strong><?= e($order['customer_name']) ?></strong><br><?= e($order['phone']) ?></p>
    <p class="muted"><?= $order['fulfilment'] === 'delivery' ? e($order['address']) : 'Pickup at the counter' ?></p>

    <h2 class="panel-title" style="margin-top:18px">Move this order</h2>
    <form method="post" action="<?= e(url('staff/order-advance')) ?>" class="stack-inline">
      <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
      <input type="hidden" name="back" value="<?= e(url('staff/orders/detail', ['id' => $order['id']])) ?>">
      <button class="btn btn-primary" type="submit">Advance one step</button>
    </form>

    <?php if (in_array($order['status'], ['received', 'confirmed', 'preparing'], true)): ?>
      <form method="post" action="<?= e(url('staff/order-cancel')) ?>" class="stack-inline"
            onsubmit="return confirm('Cancel this order and put the stock back?')">
        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
        <input type="hidden" name="back" value="<?= e(url('staff/orders')) ?>">
        <button class="btn btn-small" type="submit">Cancel and restock</button>
      </form>
      <p class="hint">Cancelling is only possible before the order is ready.</p>
    <?php endif; ?>
  </div>
</div>
