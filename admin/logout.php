<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once APP_ROOT . '/app/Core/Database.php';
require_once APP_ROOT . '/app/Core/Security.php';
require_once APP_ROOT . '/app/Core/Auth.php';

$pdo = Database::connection();
Auth::logout($pdo);
header('Location: ' . App::url('/admin/login.php'));
exit;
