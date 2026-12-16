<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once APP_ROOT . '/app/Core/Database.php';
require_once APP_ROOT . '/app/Core/Security.php';
require_once APP_ROOT . '/app/Core/Auth.php';

Security::sendHeaders();
Security::startSession();

if (Auth::check()) {
    header('Location: ' . App::url('/admin/index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
        $error = 'Session expired. Please try again.';
    } elseif (!Security::checkRateLimit('admin_login', 10, 600)) {
        $error = 'Too many login attempts from your IP. Please wait 10 minutes.';
    } else {
        $pdo = Database::connection();
        $res = Auth::attemptLogin($pdo, (string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''));
        if ($res['ok']) {
            header('Location: ' . App::url('/admin/index.php'));
            exit;
        }
        $error = $res['error'] ?? 'Login failed.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Sign In — UCHIYAT</title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="stylesheet" href="<?= App::e(App::asset('css/admin.css')) ?>">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;padding:1rem;">
  <div class="adm-card" style="width:100%;max-width:420px;padding:2rem;">
    <h1 style="margin-top:0;color:#1F3A2E;font-family:Georgia,serif;">UCHIYAT Admin</h1>
    <p style="color:#5B635E;font-size:.92rem;">Sign in with your Super Admin credentials.</p>
    <?php if ($error !== ''): ?><div class="alert alert-err"><?= App::e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= Security::csrfField() ?>
      <div style="margin-bottom:1rem;">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autofocus value="<?= App::e($_POST['email'] ?? '') ?>">
      </div>
      <div style="margin-bottom:1.25rem;">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Sign In</button>
    </form>
    <p style="margin-top:1rem;font-size:.85rem;"><a href="<?= App::e(App::url('/')) ?>">&larr; Back to UCHIYAT website</a></p>
  </div>
</body>
</html>
