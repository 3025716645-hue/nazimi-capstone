<section class="wrap section narrow">
  <header class="page-head">
    <p class="eyebrow">Order lookup</p>
    <h1 class="page-title">Find your order</h1>
    <p class="source-note">Enter the order number and the phone number used at checkout.</p>
  </header>

  <?php if (!empty($error)): ?>
    <p class="alert" role="alert"><?= e($error) ?></p>
  <?php endif; ?>

  <form class="stack" method="post" action="<?= e(url('lookup-submit')) ?>">
    <label for="number">Order number</label>
    <input id="number" name="number" type="text" value="<?= e($number ?? '') ?>" placeholder="NZ-1002" required>
    <label for="phone">Phone number used for the order</label>
    <input id="phone" name="phone" type="tel" value="<?= e($phone ?? '') ?>" placeholder="0400 000 000" required>
    <button class="btn btn-primary" type="submit">Find the order</button>
  </form>
</section>
