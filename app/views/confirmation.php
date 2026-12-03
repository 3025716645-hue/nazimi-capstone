<section class="wrap section narrow-wide">
  <header class="page-head">
    <p class="eyebrow">Step 3 of 3 · received</p>
    <h1 class="page-title">Order <?= e($order['order_number']) ?> is in</h1>
    <p class="source-note">We have sent it to the kitchen queue. Keep the order number to check the status later.</p>
  </header>

  <div class="panel-grid">
    <div class="panel">
      <h2 class="panel-title">Summary</h2>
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
      <h2 class="panel-title">Collection</h2>
      <p><strong><?= $order['fulfilment'] === 'delivery' ? 'Delivery' : 'Pickup' ?></strong><br>
        <?= $order['fulfilment'] === 'delivery' ? e($order['address']) : '12 Kent Street, Sydney NSW 2000' ?></p>
      <p class="muted">Payment: <?= $order['payment_status'] === 'paid' ? 'paid' : 'not paid yet' ?></p>
      <a class="btn btn-primary btn-block" href="<?= e(url('payment', ['id' => $order['id']])) ?>">Continue to payment</a>
      <a class="btn btn-ghost btn-block" href="<?= e(url('status', ['id' => $order['id']])) ?>">View order status</a>
    </div>
  </div>
</section>
