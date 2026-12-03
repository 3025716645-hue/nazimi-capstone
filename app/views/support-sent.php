<section class="wrap section narrow">
  <p class="eyebrow">Message sent</p>
  <h1 class="page-title">Thank you, <?= e($name) ?></h1>
  <p class="section-lede">Your message was saved as support ticket <strong>#<?= (int) $ticketId ?></strong>.
    The team replies to <?= e($email) ?>.</p>

  <dl class="summary-list">
    <div><dt>Copy to you</dt><dd><?= $toCustomer ? 'sent' : 'not sent' ?></dd></div>
    <div><dt>Copy to the manager</dt><dd><?= $toManager ? 'sent' : 'not sent' ?></dd></div>
    <?php if (!$configured): ?>
      <div><dt>Mail server</dt><dd>not configured yet — add app/config.local.php with the SMTP settings</dd></div>
    <?php elseif ($mailError): ?>
      <div><dt>Mail server</dt><dd><?= e($mailError) ?></dd></div>
    <?php endif; ?>
  </dl>

  <p class="stack-inline">
    <a class="btn btn-primary" href="index.php">Back to the site</a>
    <a class="btn btn-ghost" href="index.php?route=menu">See the menu</a>
  </p>
</section>
