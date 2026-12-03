<section class="wrap section narrow">
  <p class="eyebrow">404</p>
  <h1 class="page-title">That page is not on the menu</h1>
  <p class="section-lede">The address <code><?= e($_SERVER['REQUEST_URI'] ?? '') ?></code> did not match a page.
    It may have moved, or the link may be from an older version of the site.</p>
  <p><a class="btn btn-primary" href="index.php">Back to the home page</a></p>
</section>
