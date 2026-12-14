<?php
/**
 * Part 1 diagnostic page: one real call, and the raw JSON it produced.
 * Kept for the E3 screenshot; it answers one fixed question and takes no input,
 * so it cannot be used to drain the account.
 */
declare(strict_types=1);

require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/lib/BigModel.php';

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');

const DEMO_TOKEN = 'e3-demo-513';
if (($_GET['k'] ?? '') !== DEMO_TOKEN) {
    http_response_code(403);
    exit('Forbidden');
}

$question = 'Ask the menu: is the karaage bento available today, and what does it cost?';
$res = BigModel::chat([
    ['role' => 'system', 'content' => 'You are a restaurant assistant. Answer in one short sentence.'],
    ['role' => 'user', 'content' => 'In one sentence, say hello and name yourself.'],
]);

$safe = str_replace(BigModel::key() ?? '', '[REDACTED]', $res['raw']);
?><!doctype html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Part 1 diagnostic - BigModel raw response</title>
<style>
  body { font-family: -apple-system, "Helvetica Neue", Arial, sans-serif; margin: 0; padding: 28px;
         background: #f8f4ec; color: #1b1a17; }
  h1 { font-size: 20px; margin: 0 0 4px; }
  p.note { color: #6f6a63; font-size: 13px; margin: 0 0 18px; }
  dl { display: grid; grid-template-columns: 150px 1fr; gap: 6px 14px; font-size: 14px; margin: 0 0 20px; }
  dt { color: #6f6a63; }
  dd { margin: 0; font-weight: 600; }
  pre { background: #ffffff; border: 1px solid #e2dccf; border-radius: 10px; padding: 14px;
        font-size: 12.5px; line-height: 1.45; white-space: pre-wrap; word-break: break-word; }
  .ok { color: #2f6b32; }
  .bad { color: #b5342b; }
</style>
</head>
<body>
<h1>Part 1 &middot; one live call to the provider</h1>
<p class="note">Model <?= htmlspecialchars(BigModel::MODEL) ?> &middot; key read from outside the web root
  &middot; no key shown on this page</p>
<dl>
  <dt>Question sent</dt><dd><?= htmlspecialchars($question) ?></dd>
  <dt>HTTP status</dt><dd class="<?= $res['status'] === 200 ? 'ok' : 'bad' ?>"><?= (int) $res['status'] ?></dd>
  <dt>Round trip</dt><dd><?= (int) $res['ms'] ?> ms</dd>
  <dt>Answer field</dt><dd>choices[0].message.content</dd>
  <dt>Result</dt><dd class="<?= $res['ok'] ? 'ok' : 'bad' ?>">
    <?= $res['ok'] ? htmlspecialchars((string) $res['answer']) : htmlspecialchars((string) $res['error']) ?></dd>
</dl>
<h2 style="font-size:15px;margin:0 0 8px">Raw response body</h2>
<pre><?= htmlspecialchars($safe !== '' ? $safe : '(no body)') ?></pre>
</body>
</html>
