<section class="wrap section">
  <header class="page-head">
    <p class="eyebrow">Step 2 of 3</p>
    <h1 class="page-title">Checkout</h1>
    <p class="source-note">Pickup from 12 Kent Street, or delivery inside the Sydney CBD for $5.00.</p>
  </header>

  <?php if ($errors !== []): ?>
    <div class="alert" role="alert">
      <ul class="error-list">
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form class="checkout-layout" method="post" action="<?= e(url('checkout-submit')) ?>">
    <div class="checkout-form">
      <label for="name">Name for the order</label>
      <input id="name" name="name" type="text" value="<?= e($old['name']) ?>" required autocomplete="name">

      <label for="phone">Contact phone</label>
      <input id="phone" name="phone" type="tel" value="<?= e($old['phone']) ?>" required autocomplete="tel"
             placeholder="0400 000 000">

      <fieldset class="radio-set">
        <legend>How would you like it?</legend>
        <label class="radio-option">
          <input type="radio" name="fulfilment" value="pickup" data-fulfil
                 <?= $old['fulfilment'] === 'pickup' ? 'checked' : '' ?>>
          <span><strong>Pickup</strong> · 12 Kent Street, ready in about 15 minutes · free</span>
        </label>
        <label class="radio-option">
          <input type="radio" name="fulfilment" value="delivery" data-fulfil
                 <?= $old['fulfilment'] === 'delivery' ? 'checked' : '' ?>>
          <span><strong>Delivery</strong> · inside the CBD, about 30 minutes · $5.00</span>
        </label>
      </fieldset>

      <div id="address-wrap" class="address-wrap">
        <label for="address">Delivery address</label>
        <input id="address" name="address" type="text" value="<?= e($old['address']) ?>"
               placeholder="Street, suburb, postcode" autocomplete="street-address">
      </div>

      <button class="btn btn-primary" type="submit">Place the order</button>
      <p class="hint">You will see a summary and a simulated payment step next. No card details are stored.</p>
    </div>

    <aside class="cart-summary">
      <h2 class="summary-title">What you ordered</h2>
      <ul class="mini-list">
        <?php foreach ($cart['lines'] as $line): ?>
          <li><span><?= (int) $line['qty'] ?> × <?= e($line['name']) ?></span><span><?= e(money((int) $line['line_total_cents'])) ?></span></li>
        <?php endforeach; ?>
      </ul>
      <dl class="summary-list">
        <div><dt>Subtotal</dt><dd><?= e(money((int) $cart['subtotal'])) ?></dd></div>
        <div><dt>Delivery fee</dt><dd id="fee-preview">$0.00</dd></div>
      </dl>
    </aside>
  </form>
</section>
