<section class="wrap section">
  <header class="page-head">
    <p class="eyebrow">Menu</p>
    <h1 class="page-title">Our menu</h1>
    <p class="source-note">Source of this page: <strong><?= e($source) ?></strong><?php if (!empty($loggedIn)): ?>
      · signed in as <?= e($_SESSION['customer']['name']) ?><?php endif; ?></p>
  </header>

  <nav class="filter-strip" aria-label="Menu categories">
    <a class="chip<?= $slug === '' ? ' is-active' : '' ?>" href="?route=<?= !empty($loggedIn) ? 'menu-db' : 'menu' ?>">All</a>
    <?php foreach ($menu['categories'] as $cat): ?>
      <a class="chip<?= $slug === $cat['slug'] ? ' is-active' : '' ?>"
         href="?route=<?= !empty($loggedIn) ? 'menu-db' : 'menu' ?>&amp;category=<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></a>
    <?php endforeach; ?>
  </nav>

  <div class="dish-grid">
    <?php foreach ($menu['items'] as $dish): ?>
      <?php if ($slug !== ''): ?>
        <?php
          $match = false;
          foreach ($menu['categories'] as $cat) {
              if ($cat['slug'] === $slug && (int) $cat['id'] === (int) $dish['category_id']) { $match = true; }
          }
          if (!$match) { continue; }
        ?>
      <?php endif; ?>
      <article class="dish-card<?= ((int) $dish['is_available'] === 0) ? ' is-soldout' : '' ?>">
        <div class="dish-media">
          <img src="<?= e(defined('ASSET_BASE') ? ASSET_BASE : '') ?>assets/images/<?= e($dish['image_path']) ?>" alt="<?= e($dish['name']) ?>" loading="lazy">
          <?php if ((int) $dish['is_available'] === 0): ?>
            <span class="badge badge-soldout">Sold out</span>
          <?php endif; ?>
        </div>
        <div class="dish-body">
          <h3 class="dish-name"><?= e($dish['name']) ?></h3>
          <p class="dish-desc"><?= e($dish['description']) ?></p>
          <?php if ($dish['dietary'] !== ''): ?>
            <p class="dish-diet"><?= e($dish['dietary']) ?></p>
          <?php endif; ?>
          <div class="dish-footer">
            <span class="dish-price"><?= e(money((int) $dish['price_cents'])) ?></span>
            <?php if (!empty($dish['rating'])): ?>
              <span class="dish-rating"><?= number_format((float) $dish['rating'], 1) ?> / 5</span>
            <?php endif; ?>
            <?php if (!MenuModel::isAvailable($dish)): ?>
              <button class="btn btn-small" type="button" disabled>Unavailable</button>
            <?php else: ?>
              <form method="post" action="<?= e(url('cart-add')) ?>" class="add-form">
                <input type="hidden" name="item_id" value="<?= (int) $dish['id'] ?>">
                <input type="hidden" name="qty" value="1">
                <input type="hidden" name="back" value="<?= e(url(!empty($loggedIn) ? 'menu-db' : 'menu', $slug === '' ? [] : ['category' => $slug])) ?>">
                <button class="btn btn-small btn-primary" type="submit">Add to order</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
