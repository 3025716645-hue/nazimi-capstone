<section class="wrap section narrow-wide">
  <header class="page-head">
    <p class="eyebrow">Payment</p>
    <h1 class="page-title">Pay for order <?= e($order['order_number']) ?></h1>
    <p class="source-note">This payment step is simulated for the capstone project. The card number is checked
      for shape only and is never written to the database.</p>
  </header>

  <?php if (!empty($error)): ?>
    <p class="alert" role="alert"><?= e($error) ?></p>
  <?php endif; ?>

  <div class="panel-grid">
    <form class="panel stack" method="post" action="<?= e(url('payment-submit', ['id' => $order['id']])) ?>">
      <h2 class="panel-title">Card details (simulated)</h2>
      <label for="card">Card number</label>
      <input id="card" name="card" type="text" inputmode="numeric" placeholder="4242 4242 4242 4242" required>
      <label for="card_name">Name on card</label>
      <input id="card_name" name="card_name" type="text" required autocomplete="cc-name">
      <button class="btn btn-primary" type="submit">Pay <?= e(money((int) $order['total_cents'])) ?></button>
      <p class="hint">Use any 16 digits for the demo, for example 4242 4242 4242 4242.</p>
    </form>

    <div class="panel">
      <h2 class="panel-title">Order</h2>
      <ul class="mini-list">
        <?php foreach ($items as $item): ?>
          <li><span><?= (int) $item['quantity'] ?> × <?= e($item['item_name']) ?></span>
              <span><?= e(money((int) $item['line_total_cents'])) ?></span></li>
        <?php endforeach; ?>
      </ul>
      <dl class="summary-list">
        <div><dt>Delivery</dt><dd><?= e(money((int) $order['delivery_fee_cents'])) ?></dd></div>
        <div class="summary-total"><dt>Total</dt><dd><?= e(money((int) $order['total_cents'])) ?></dd></div>
      </dl>
    </div>
  </div>
</section>
