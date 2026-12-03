<?php
/**
 * Staff login gate.
 * This is a standalone file on purpose: the brief asks for a separate
 * staff_login.php that shows "Access denied – staff login required" when a
 * staff page is opened without a session (see ?denied=1).
 */

declare(strict_types=1);

require __DIR__ . '/../app/config.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
session_start();

require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/models/UserModel.php';

$error = null;
$denied = isset($_GET['denied']);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $staff = UserModel::verifyStaff($email, $password);

    if ($staff === null) {
        http_response_code(401);
        $error = 'That email and password did not match a staff account.';
    } else {
        session_regenerate_id(true);
        $_SESSION['staff'] = $staff;
        header('Location: index.php?route=staff/overview');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Staff login · Nazimi</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="staff-login">
<main class="wrap section narrow">
  <p class="eyebrow">Staff area</p>
  <h1 class="page-title">Staff login</h1>

  <?php if ($denied): ?>
    <p class="alert" role="alert">Access denied – staff login required.</p>
  <?php endif; ?>
  <?php if ($error !== null): ?>
    <p class="alert" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>

  <form class="stack" method="post" action="staff_login.php">
    <label for="email">Work email</label>
    <input id="email" name="email" type="email" required autocomplete="username">
    <label for="password">Password</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
    <button class="btn btn-primary" type="submit">Sign in</button>
  </form>

  <p class="hint">Demo staff accounts: manager@nazimi.example, kitchen@nazimi.example, counter@nazimi.example · password Kitchen2026!</p>
</main>
</body>
</html>
