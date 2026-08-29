<?php
/**
 * Prompt Empire — first-run setup
 * Creates the one admin account. Runs exactly once: as soon as an
 * admin_users row exists, this page always redirects to the login
 * screen, so it's safe to leave the file on the server (though
 * deleting it afterward is fine too, if you'd rather).
 */
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if (pe_has_admin_account()) {
    header('Location: admin/login.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['password_confirm'] ?? '');

    if (strlen($username) < 3) {
        $errors[] = 'Username must be at least 3 characters.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = pe_db()->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)');
        $stmt->execute([$username, $hash]);

        header('Location: admin/login.php?welcome=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Set up — <?= pe_e(SITE_NAME) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="pe-login-wrap">
  <div class="pe-login-card">
    <p class="pe-eyebrow">One-Time Setup</p>
    <h1 class="pe-title">Create Admin</h1>
    <p class="pe-tagline">This runs once. Choose a username and a password you'll remember — there's no recovery email on a self-hosted script, so store it somewhere safe.</p>

    <?php foreach ($errors as $error): ?>
      <div class="pe-alert pe-alert-error"><?= pe_e($error) ?></div>
    <?php endforeach; ?>

    <form method="post" action="setup.php">
      <div class="pe-field">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required minlength="3"
               value="<?= pe_e($_POST['username'] ?? '') ?>">
      </div>
      <div class="pe-field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required minlength="8">
        <span class="hint">At least 8 characters.</span>
      </div>
      <div class="pe-field">
        <label for="password_confirm">Confirm password</label>
        <input type="password" id="password_confirm" name="password_confirm" required minlength="8">
      </div>
      <button type="submit" class="pe-btn pe-btn-primary" style="width:100%;">Create account &amp; continue</button>
    </form>
  </div>
</div>
</body>
</html>
