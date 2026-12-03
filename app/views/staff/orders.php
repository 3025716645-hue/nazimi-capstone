<section class="staff-head">
  <h1 class="page-title">Orders</h1>
  <p class="source-note">Every order, newest first. Open one to move it forward or cancel it.</p>
</section>

<nav class="filter-strip" aria-label="Filter by status">
  <a class="chip<?= $filter === '' ? ' is-active' : '' ?>" href="<?= e(url('staff/orders')) ?>">All</a>
  <?php foreach ($statuses as $status): ?>
    <a class="chip<?= $filter === $status ? ' is-active' : '' ?>"
       href="<?= e(url('staff/orders', ['status' => $status])) ?>"><?= e($status) ?></a>
  <?php endforeach; ?>
</nav>

<table class="table">
  <thead>
    <tr><th>Order</th><th>Placed</th><th>Customer</th><th>Type</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr>
  </thead>
  <tbody>
  <?php foreach ($orders as $order): ?>
    <tr>
      <td><?= e($order['order_number']) ?></td>
      <td><?= e(date('j M, g:i a', strtotime((string) $order['placed_at'] . ' UTC'))) ?></td>
      <td><?= e($order['customer_name']) ?></td>
      <td><?= e($order['fulfilment']) ?></td>
      <td><?= e(money((int) $order['total_cents'])) ?></td>
      <td><?= e($order['payment_status']) ?></td>
      <td><span class="pill pill-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td>
      <td><a href="<?= e(url('staff/orders/detail', ['id' => $order['id']])) ?>">Open</a></td>
    </tr>
  <?php endforeach; ?>
  <?php if ($orders === []): ?>
    <tr><td colspan="8" class="muted">No orders with this status.</td></tr>
  <?php endif; ?>
  </tbody>
</table>
