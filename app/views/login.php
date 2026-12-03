<section class="wrap section narrow">
  <h1 class="page-title">Customer login</h1>
  <p class="section-lede">The menu page that reads from SQLite is only shown to signed-in customers,
    which is what makes it a second, different URL from the public menu.</p>

  <?php if (!empty($error)): ?>
    <p class="alert" role="alert"><?= e($error) ?></p>
  <?php endif; ?>

  <form class="stack" method="post" action="<?= e(url('login-submit')) ?>">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($email ?? '') ?>" required autocomplete="email">

    <label for="password">Password</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">

    <button class="btn btn-primary" type="submit">Sign in</button>
  </form>

  <p class="hint">Demo account for this project: <strong>demo@nazimi.example</strong> · password <strong>Nazimi2026!</strong></p>
</section>
