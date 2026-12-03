<section class="staff-head">
  <h1 class="page-title">Today at Nazimi</h1>
  <p class="source-note">Signed in as <?= e($staff['name']) ?> (<?= e($staff['role']) ?>) · <?= e(date('D j M Y, g:i a')) ?></p>
</section>

<div class="stat-grid">
  <div class="stat-card">
    <span class="stat-label">Served so far</span>
    <span class="stat-value"><?= e(money((int) $stats['served_cents'])) ?></span>
    <span class="stat-note">orders picked up, paid or completed</span>
  </div>
  <div class="stat-card">
    <span class="stat-label">Open orders</span>
    <span class="stat-value"><?= count($queue) ?></span>
    <span class="stat-note">in the kitchen queue right now</span>
  </div>
  <div class="stat-card">
    <span class="stat-label">Oldest open order</span>
    <span class="stat-value"><?= $queue ? OrderModel::minutesOld($queue[0]) . ' min' : '—' ?></span>
    <span class="stat-note">waiting against the 10 minute target</span>
  </div>
  <div class="stat-card">
    <span class="stat-label">Dishes with no stock</span>
    <span class="stat-value"><?= count(array_filter(MenuModel::inventory(), static fn ($i) => (int) $i['quantity_remaining'] === 0)) ?></span>
    <span class="stat-note">shown as sold out on the menu</span>
  </div>
</div>

<div class="panel-grid">
  <div class="panel">
    <h2 class="panel-title">Last 7 days</h2>
    <table class="table">
      <thead><tr><th>Day</th><th>Orders</th><th>Value</th></tr></thead>
      <tbody>
      <?php foreach ($stats['by_day'] as $day): ?>
        <tr><td><?= e($day['day']) ?></td><td><?= (int) $day['orders'] ?></td><td><?= e(money((int) $day['cents'])) ?></td></tr>
      <?php endforeach; ?>
      <?php if ($stats['by_day'] === []): ?><tr><td colspan="3" class="muted">No orders in the last seven days.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="panel">
    <h2 class="panel-title">Top five dishes</h2>
    <table class="table">
      <thead><tr><th>Dish</th><th>Sold</th><th>Value</th></tr></thead>
      <tbody>
      <?php foreach ($stats['top'] as $row): ?>
        <tr><td><?= e($row['item_name']) ?></td><td><?= (int) $row['qty'] ?></td><td><?= e(money((int) $row['cents'])) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="panel" style="margin-top:20px">
  <h2 class="panel-title">Latest ten orders</h2>
  <table class="table">
    <thead><tr><th>Order</th><th>Placed</th><th>Customer</th><th>Type</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($stats['recent'] as $order): ?>
      <tr>
        <td><a href="<?= e(url('staff/orders/detail', ['id' => $order['id']])) ?>"><?= e($order['order_number']) ?></a></td>
        <td><?= e(date('j M, g:i a', strtotime((string) $order['placed_at'] . ' UTC'))) ?></td>
        <td><?= e($order['customer_name']) ?></td>
        <td><?= e($order['fulfilment']) ?></td>
        <td><?= e(money((int) $order['total_cents'])) ?></td>
        <td><span class="pill pill-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
