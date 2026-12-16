<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/config.php';
require_once APP_ROOT . '/app/Core/Database.php';
require_once APP_ROOT . '/app/Core/Security.php';
require_once APP_ROOT . '/app/Core/Auth.php';
require_once APP_ROOT . '/app/Core/Validator.php';

Security::sendHeaders();
Security::startSession();

$pdo = Database::connection();
$currentAdmin = Auth::requireAdmin();
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');

$navItems = [
    'index.php' => 'Dashboard',
    'enquiries.php' => 'Enquiries',
    'pages.php' => 'Pages & Sections',
    'navigation.php' => 'Navigation',
    'media.php' => 'Media Library',
    'content.php' => 'Content Modules',
    'testimonials.php' => 'Testimonials',
    'footer.php' => 'Footer & Social',
    'settings.php' => 'Settings & Security',
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= App::e($adminTitle ?? 'Admin CMS') ?> — UCHIYAT</title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="stylesheet" href="<?= App::e(App::asset('css/admin.css')) ?>">
</head>
<body>
<div class="adm-shell">
  <aside class="adm-sidebar">
    <a class="adm-brand" href="<?= App::e(App::url('/admin/index.php')) ?>">UCHIYAT CMS</a>
    <?php foreach ($navItems as $file => $label): ?>
      <a href="<?= App::e(App::url('/admin/' . $file)) ?>" class="<?= $currentScript === $file ? 'active' : '' ?>"><?= App::e($label) ?></a>
    <?php endforeach; ?>
    <div style="margin-top:auto;padding-top:1rem;border-top:1px solid rgba(255,255,255,.15);display:flex;flex-direction:column;gap:.35rem;">
      <a href="<?= App::e(App::url('/')) ?>" target="_blank" rel="noopener">View Public Site &nearr;</a>
      <a href="<?= App::e(App::url('/admin/logout.php')) ?>">Sign Out (<?= App::e($currentAdmin['name']) ?>)</a>
    </div>
  </aside>
  <main class="adm-main">
    <div class="adm-topbar">
      <h1 style="margin:0;font-size:1.5rem;"><?= App::e($adminTitle ?? 'Dashboard') ?></h1>
      <span class="badge">Super Admin: <?= App::e($currentAdmin['email']) ?></span>
    </div>
