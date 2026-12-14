<?php /** Chat page. Every value here is escaped: question, answer and messages. */ ?>
<section class="wrap section chat-page">
  <p class="eyebrow">Ask the menu</p>
  <h1>Ask Nazimi</h1>
  <p class="lead">Ask about a dish, a price, something vegan, or what fits a budget. The answers come from the
    restaurant's own menu database &mdash; nothing else.</p>

  <?php if (!$configured): ?>
    <p class="notice notice-warn">The assistant is not configured on this server. The menu pages still work.</p>
  <?php endif; ?>

  <form class="chat-form" method="post" action="<?= e(url('chat')) ?>">
    <label class="sr-only" for="question">Your question</label>
    <input id="question" name="question" type="text" maxlength="<?= (int) $maxQuestion ?>"
           placeholder="Which dishes are vegan?" autocomplete="off" required>
    <button class="btn btn-primary" type="submit">Ask</button>
  </form>
  <p class="hint">Limit <?= (int) $maxQuestion ?> characters, checked on the server too.</p>

  <?php if ($last): ?>
    <div class="chat-thread">
      <div class="bubble bubble-q">
        <span class="bubble-label">You</span>
        <p><?= e($last['question']) ?></p>
      </div>
      <div class="bubble bubble-a<?= $last['error'] ? ' bubble-error' : '' ?>">
        <span class="bubble-label">
          <?= $last['error'] ? 'Nazimi assistant' : 'Nazimi assistant' ?>
          <?php if (($last['source'] ?? '') === 'php'): ?>
            <em class="badge-calc">total computed by the site, not the model</em>
          <?php endif; ?>
        </span>
        <p><?= e($last['error'] ?: $last['answer']) ?></p>
      </div>
    </div>
  <?php endif; ?>

  <div class="chat-samples">
    <p class="hint">Try: <em>How much is the edamame?</em> &middot; <em>Which dishes are vegan?</em> &middot;
      <em>Two mains under $40</em> &middot; <em>Something spicy but vegetarian under $15?</em></p>
  </div>

  <hr class="rule">

  <h2 class="chat-sub">Allergen check</h2>
  <p class="hint">Reads the allergen column in the database. If a dish is not listed against an allergen,
    that is not a promise that it is safe &mdash; ask the restaurant.</p>
  <form class="chat-form" method="post" action="<?= e(url('chat-allergen')) ?>">
    <label class="sr-only" for="allergen">Allergen</label>
    <select id="allergen" name="allergen">
      <option value="">Choose an allergen…</option>
      <?php foreach ($allergens as $a): ?>
        <option value="<?= e($a) ?>"<?= ($allergenResult && strtolower($allergenResult['asked'] ?? '') === $a) ? ' selected' : '' ?>><?= e(ucfirst($a)) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Check</button>
  </form>

  <?php if ($allergenResult): ?>
    <div class="allergen-result">
      <p><strong><?= e($allergenResult['message']) ?></strong></p>
      <?php if (!empty($allergenResult['dishes'])): ?>
        <ul class="mini-list">
          <?php foreach ($allergenResult['dishes'] as $d): ?>
            <li><span><?= e($d['name']) ?></span><span><?= e($d['allergens']) ?></span></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</section>
