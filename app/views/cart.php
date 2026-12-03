<section class="wrap section">
  <header class="page-head">
    <p class="eyebrow">Step 1 of 3</p>
    <h1 class="page-title">Your order</h1>
    <?php if (!empty($_SESSION['flash'])): ?>
      <p class="alert alert-ok"><?= e($_SESSION['flash']) ?></p>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
  </header>

  <?php if ($cart['lines'] === []): ?>
    <p class="section-lede">Nothing in the cart yet.</p>
    <a class="btn btn-primary" href="<?= e(url('menu')) ?>">Look at the menu</a>
  <?php else: ?>
    <div class="cart-layout">
      <div class="cart-table">
        <?php foreach ($cart['lines'] as $line): ?>
          <div class="cart-row<?= $line['available'] ? '' : ' is-unavailable' ?>">
            <img class="cart-thumb" src="assets/images/<?= e($line['image_path']) ?>" alt="">
            <div class="cart-line-main">
              <p class="cart-name"><?= e($line['name']) ?></p>
              <p class="cart-unit"><?= e(money((int) $line['price_cents'])) ?> each<?= $line['available'] ? '' : ' · sold out' ?></p>
            </div>
            <form class="qty-form" method="post" action="<?= e(url('cart-update')) ?>">
              <input type="hidden" name="item_id" value="<?= (int) $line['id'] ?>">
              <label class="sr-only" for="qty-<?= (int) $line['id'] ?>">Quantity</label>
              <input id="qty-<?= (int) $line['id'] ?>" class="qty-input" type="number" name="qty"
                     value="<?= (int) $line['qty'] ?>" min="1" max="20">
              <button class="btn btn-small" type="submit">Update</button>
            </form>
            <p class="cart-line-total"><?= e(money((int) $line['line_total_cents'])) ?></p>
            <form method="post" action="<?= e(url('cart-remove')) ?>">
              <input type="hidden" name="item_id" value="<?= (int) $line['id'] ?>">
              <button class="link-button" type="submit">Remove</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>

      <aside class="cart-summary">
        <h2 class="summary-title">Summary</h2>
        <dl class="summary-list">
          <div><dt>Items</dt><dd><?= (int) $cart['count'] ?></dd></div>
          <div><dt>Subtotal</dt><dd><?= e(money((int) $cart['subtotal'])) ?></dd></div>
          <div><dt>Delivery</dt><dd>$5.00 (if chosen at checkout)</dd></div>
        </dl>
        <a class="btn btn-primary btn-block" href="<?= e(url('checkout')) ?>">Go to checkout</a>
        <a class="btn btn-ghost btn-block" href="<?= e(url('menu')) ?>">Add more dishes</a>
      </aside>
    </div>
  <?php endif; ?>
</section>
