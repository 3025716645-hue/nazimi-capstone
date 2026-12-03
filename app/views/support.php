<section class="wrap section narrow">
  <header class="page-head">
    <p class="eyebrow">Support</p>
    <h1 class="page-title">Message the Nazimi team</h1>
    <p class="source-note">Allergies, a late order, a wrong item: send it here and the manager will reply by email.
      We answer in one business day.</p>
  </header>

  <?php if ($errors !== []): ?>
    <div class="alert" role="alert">
      <ul class="error-list">
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form class="stack" method="post" action="<?= e($action ?? (defined('FORM_ACTION') ? FORM_ACTION : url('support-submit'))) ?>">
    <label for="name">Your name</label>
    <input id="name" name="name" type="text" value="<?= e($old['name']) ?>" required autocomplete="name">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($old['email']) ?>" required autocomplete="email">

    <label for="subject">Subject (80 characters maximum)</label>
    <input id="subject" name="subject" type="text" maxlength="80" value="<?= e($old['subject']) ?>" required>

    <label for="message">Message (at least 10 characters)</label>
    <textarea id="message" name="message" rows="6" minlength="10" required><?= e($old['message']) ?></textarea>

    <button class="btn btn-primary" type="submit">Send the message</button>
  </form>
</section>
