<section class="hero">
  <div class="wrap hero-inner">
    <p class="eyebrow">Sydney CBD · Japanese kitchen and sushi bar</p>
    <h1>Order from the counter,<br>or have it delivered.</h1>
    <p class="hero-copy">Nazimi serves sushi, ramen and bento from Kent Street. Order online for pickup
      or delivery inside the CBD, and follow the order from the kitchen to your door.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="<?= e(url('menu')) ?>">View the menu</a>
      <a class="btn btn-ghost" href="<?= e(url('menu-db')) ?>">Menu from the database</a>
    </div>
  </div>
</section>

<section class="wrap section">
  <h2 class="section-title">Today from the kitchen</h2>
  <p class="section-lede">Three dishes the kitchen is proud of this week. The full menu has
    <?= (int) $itemCount ?> dishes across <?= (int) $categoryCount ?> categories.</p>

  <div class="dish-grid">
    <?php foreach ($featured as $dish): ?>
      <article class="dish-card">
        <div class="dish-media">
          <img src="assets/images/<?= e($dish['image_path']) ?>" alt="<?= e($dish['name']) ?>" loading="lazy">
        </div>
        <div class="dish-body">
          <p class="dish-cat"><?= e($dish['category_name']) ?></p>
          <h3 class="dish-name"><?= e($dish['name']) ?></h3>
          <p class="dish-desc"><?= e($dish['description']) ?></p>
          <p class="dish-price"><?= e(money((int) $dish['price_cents'])) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="wrap section how">
  <div class="how-item">
    <span class="how-num">01</span>
    <h3>Choose pickup or delivery</h3>
    <p>Pickup is free. Delivery is $5.00 inside the CBD and takes about 30 minutes.</p>
  </div>
  <div class="how-item">
    <span class="how-num">02</span>
    <h3>Pay online</h3>
    <p>The payment step is simulated for this project, so no card details are stored.</p>
  </div>
  <div class="how-item">
    <span class="how-num">03</span>
    <h3>Follow the order</h3>
    <p>Every order gets a number you can look up to see whether it is being prepared or ready.</p>
  </div>
</section>
