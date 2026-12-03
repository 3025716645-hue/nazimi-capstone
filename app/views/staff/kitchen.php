<section class="staff-head">
  <h1 class="page-title">Kitchen queue</h1>
  <p class="source-note">Oldest order first. An order that has been waiting 10 minutes or more and has not been
    acknowledged is flagged LATE. Each button moves the order forward exactly one step.</p>
</section>

<?php if ($orders === []): ?>
  <p class="section-lede">Nothing in the queue. New orders appear here as soon as a customer checks out.</p>
<?php endif; ?>

<div class="queue">
<?php foreach ($orders as $order): ?>
  <article class="queue-card<?= $order['is_late'] ? ' is-late' : '' ?>">
    <header class="queue-head">
      <div>
        <p class="queue-number"><?= e($order['order_number']) ?>
          <?php if ($order['is_late']): ?><span class="pill pill-late">LATE</span><?php endif; ?>
        </p>
        <p class="muted"><?= (int) $order['minutes_old'] ?> minutes · <?= e($order['fulfilment']) ?> · <?= e($order['customer_name']) ?></p>
      </div>
      <span class="pill pill-<?= e($order['status']) ?>"><?= e($order['status']) ?></span>
    </header>

    <ul class="queue-items">
      <?php foreach ($order['items'] as $item): ?>
        <li><span><?= (int) $item['quantity'] ?> × <?= e($item['item_name']) ?></span></li>
      <?php endforeach; ?>
    </ul>

    <form method="post" action="<?= e(url('staff/order-advance')) ?>" class="queue-actions">
      <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
      <input type="hidden" name="back" value="<?= e(url('staff/kitchen')) ?>">
      <button class="btn btn-primary btn-small" type="submit">
        <?= $order['status'] === 'received' ? 'Acknowledge (confirm)' : ($order['status'] === 'confirmed' ? 'Start preparing' : ($order['status'] === 'preparing' ? 'Mark ready' : 'Mark picked up')) ?>
      </button>
      <a class="btn btn-ghost btn-small" href="<?= e(url('staff/orders/detail', ['id' => $order['id']])) ?>">Open order</a>
    </form>
  </article>
<?php endforeach; ?>
</div>
