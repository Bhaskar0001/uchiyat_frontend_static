<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once APP_ROOT . '/app/Core/Database.php';
require_once APP_ROOT . '/app/Core/Security.php';
require_once APP_ROOT . '/app/Core/Validator.php';

Security::sendHeaders();
Security::startSession();

$lockFile = APP_ROOT . '/storage/install.lock';
$isLocked = is_file($lockFile);

$error = '';
$success = '';
$dbOk = false;
$adminExists = false;

try {
    $pdo = Database::connection();
    $dbOk = true;
    $stmt = $pdo->query("SHOW TABLES LIKE 'admins'");
    if ($stmt->fetch()) {
        $count = (int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
        $adminExists = $count > 0;
        if ($adminExists && !$isLocked) {
            @file_put_contents($lockFile, 'Locked at ' . date('c') . PHP_EOL);
            $isLocked = true;
        }
    }
} catch (Throwable $e) {
    $error = 'Database connection failed. Please configure .env and ensure MySQL is running.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isLocked && $dbOk && !$adminExists) {
    if (!Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $name = Validator::sanitizeText($_POST['name'] ?? '', 120);
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $importSql = !empty($_POST['import_sql']);

        if (mb_strlen($name) < 2) {
            $error = 'Please enter your name.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid admin email address.';
        } elseif (strlen($password) < 10) {
            $error = 'Password must be at least 10 characters long.';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            try {
                if ($importSql) {
                    $schemaSql = file_get_contents(APP_ROOT . '/database/schema.sql');
                    $seedSql = file_get_contents(APP_ROOT . '/database/seed.sql');
                    if ($schemaSql !== false) {
                        $pdo->exec($schemaSql);
                    }
                    if ($seedSql !== false) {
                        $pdo->exec($seedSql);
                    }
                }

                $tableCheck = $pdo->query("SHOW TABLES LIKE 'admins'")->fetch();
                if (!$tableCheck) {
                    $error = 'Database tables are missing. Please import database/schema.sql or check "Import schema & seed data".';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $ins = $pdo->prepare('INSERT INTO admins (name, email, password_hash, is_active) VALUES (?, ?, ?, 1)');
                    $ins->execute([$name, $email, $hash]);
                    @file_put_contents($lockFile, 'Locked at ' . date('c') . ' by ' . $email . PHP_EOL);
                    $isLocked = true;
                    $success = 'Super Admin created and installer is now locked. You can sign in at /admin/login.php.';
                }
            } catch (Throwable $e) {
                App::logError('Installer error: ' . $e->getMessage());
                $error = 'Setup failed: ' . $e->getMessage();
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>UCHIYAT — One-Time Secure Installer</title>
  <meta name="robots" content="noindex,nofollow">
  <style>
    body{font-family:system-ui,-apple-system,sans-serif;background:#F7F3EB;color:#222624;margin:0;padding:2rem 1rem;}
    .card{max-width:520px;margin:2rem auto;background:#fff;border:1px solid #e2dccf;border-radius:12px;padding:2rem;box-shadow:0 8px 24px rgba(0,0,0,.06);}
    h1{margin-top:0;color:#1F3A2E;font-size:1.6rem;}
    .field{margin-bottom:1rem;}
    label{display:block;font-weight:600;margin-bottom:.35rem;font-size:.92rem;}
    input[type=text],input[type=email],input[type=password]{width:100%;box-sizing:border-box;padding:.65rem .8rem;border:1px solid #cfc6b4;border-radius:8px;font-size:1rem;}
    .btn{background:#1F3A2E;color:#fff;border:none;padding:.75rem 1.25rem;border-radius:8px;font-size:1rem;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block;}
    .alert{padding:.85rem 1rem;border-radius:8px;margin-bottom:1rem;font-size:.95rem;}
    .alert-err{background:#fdecea;color:#8a1f17;border:1px solid #f5c2be;}
    .alert-ok{background:#edf7ed;color:#1b5e20;border:1px solid #c3e6cb;}
    .muted{color:#5c615e;font-size:.9rem;}
  </style>
</head>
<body>
<div class="card">
  <h1>UCHIYAT Secure Installer</h1>
  <?php if ($success !== ''): ?>
    <div class="alert alert-ok"><?= App::e($success) ?></div>
    <a class="btn" href="<?= App::e(App::url('/admin/login.php')) ?>">Go to Admin Login</a>
  <?php elseif ($isLocked || $adminExists): ?>
    <div class="alert alert-ok">Installer is locked because a Super Admin already exists.</div>
    <p class="muted">For security, this installer cannot be run again. If you need to reset access, manage it directly in MySQL or remove <code>storage/install.lock</code> only during controlled maintenance.</p>
    <a class="btn" href="<?= App::e(App::url('/admin/login.php')) ?>">Go to Admin Login</a>
  <?php else: ?>
    <?php if ($error !== ''): ?>
      <div class="alert alert-err"><?= App::e($error) ?></div>
    <?php endif; ?>
    <p class="muted">Create your single Super Admin account. Never reuse passwords shared in chat.</p>
    <form method="post" autocomplete="off">
      <?= Security::csrfField() ?>
      <div class="field">
        <label for="name">Super Admin Name</label>
        <input type="text" id="name" name="name" required value="<?= App::e($_POST['name'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="email">Admin Email</label>
        <input type="email" id="email" name="email" required value="<?= App::e($_POST['email'] ?? '') ?>">
      </div>
      <div class="field">
        <label for="password">Password (min 10 characters)</label>
        <input type="password" id="password" name="password" minlength="10" required>
      </div>
      <div class="field">
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" minlength="10" required>
      </div>
      <div class="field">
        <label><input type="checkbox" name="import_sql" value="1" checked> Import <code>database/schema.sql</code> and <code>database/seed.sql</code> if tables are not yet created</label>
      </div>
      <button type="submit" class="btn">Complete Setup & Lock Installer</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
