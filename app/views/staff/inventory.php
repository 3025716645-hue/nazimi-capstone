<section class="staff-head">
  <h1 class="page-title">Inventory</h1>
  <p class="source-note">Change a quantity and save. A dish at zero is shown as sold out on the customer menu
    and cannot be added to a cart; the server checks the value again, the form is not trusted.</p>
</section>

<table class="table table-inventory">
  <thead>
    <tr><th>Dish</th><th>Category</th><th>Stock</th><th>On the menu</th><th>Change</th></tr>
  </thead>
  <tbody>
  <?php foreach ($items as $item): ?>
    <?php $soldOut = ((int) $item['quantity_remaining'] === 0); ?>
    <tr class="<?= $soldOut ? 'row-soldout' : '' ?>">
      <td><?= e($item['name']) ?></td>
      <td class="muted"><?= e($item['category_name']) ?></td>
      <td><strong><?= (int) $item['quantity_remaining'] ?></strong></td>
      <td>
        <?php if ($soldOut): ?>
          <span class="pill pill-soldout">sold out</span>
        <?php elseif ((int) $item['is_available'] === 0): ?>
          <span class="pill pill-cancelled">withdrawn</span>
        <?php else: ?>
          <span class="pill pill-ready">available</span>
        <?php endif; ?>
      </td>
      <td>
        <form class="inline-form" method="post" action="<?= e(url('staff/inventory-update')) ?>">
          <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">
          <label class="sr-only" for="stock-<?= (int) $item['id'] ?>">Stock for <?= e($item['name']) ?></label>
          <input id="stock-<?= (int) $item['id'] ?>" class="qty-input" type="number" name="quantity_remaining"
                 min="0" max="999" value="<?= (int) $item['quantity_remaining'] ?>" required>
          <button class="btn btn-small" type="submit">Save</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<p class="hint">Setting a quantity to 0 marks the dish sold out. Raising it above 0 puts it back on the menu.</p>
