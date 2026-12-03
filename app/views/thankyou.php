<section class="wrap section narrow">
  <p class="eyebrow">Thank you</p>
  <h1 class="page-title">Order <?= e($order['order_number']) ?> is confirmed</h1>
  <p class="section-lede">Payment is marked as received. The kitchen now sees the order in its queue,
    and this page is your receipt.</p>

  <dl class="summary-list">
    <div><dt>Paid</dt><dd><?= e(money((int) $order['total_cents'])) ?></dd></div>
    <div><dt><?= $order['fulfilment'] === 'delivery' ? 'Delivering to' : 'Collect from' ?></dt>
      <dd><?= $order['fulfilment'] === 'delivery' ? e($order['address']) : '12 Kent Street, Sydney NSW 2000' ?></dd></div>
    <div><dt>Contact</dt><dd><?= e($order['phone']) ?></dd></div>
  </dl>

  <p class="stack-inline">
    <a class="btn btn-primary" href="<?= e(url('status', ['id' => $order['id']])) ?>">Track this order</a>
    <a class="btn btn-ghost" href="<?= e(url('menu')) ?>">Back to the menu</a>
  </p>
</section>
