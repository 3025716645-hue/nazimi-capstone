<section class="wrap section narrow-wide">
  <header class="page-head">
    <p class="eyebrow">Order status</p>
    <h1 class="page-title"><?= e($order['order_number']) ?></h1>
    <p class="source-note">Placed <?= e(date('D j M Y, g:i a', strtotime((string) $order['placed_at'] . ' UTC'))) ?>
      · <?= $order['fulfilment'] === 'delivery' ? 'delivery' : 'pickup' ?>
      · <?= $order['payment_status'] === 'paid' ? 'paid' : 'not paid' ?></p>
  </header>

  <ol class="timeline">
    <?php foreach ($timeline as $step): ?>
      <li class="timeline-step<?= $step['done'] ? ' is-done' : '' ?><?= $step['current'] ? ' is-current' : '' ?>">
        <span class="timeline-dot" aria-hidden="true"></span>
        <span class="timeline-label"><?= e(ucfirst(str_replace('_', ' ', $step['name']))) ?></span>
      </li>
    <?php endforeach; ?>
  </ol>

  <div class="panel-grid">
    <div class="panel">
      <h2 class="panel-title">What is in the order</h2>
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
      <h2 class="panel-title">Need it again?</h2>
      <p class="muted">Ordering again puts the still-available dishes back in your cart at today's prices.</p>
      <form method="post" action="<?= e(url('reorder', ['id' => $order['id']])) ?>">
        <button class="btn btn-primary btn-block" type="submit">Order this again</button>
      </form>
      <a class="btn btn-ghost btn-block" href="<?= e(url('lookup')) ?>">Look up another order</a>
    </div>
  </div>
</section>
