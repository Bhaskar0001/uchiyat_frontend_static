<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once APP_ROOT . '/app/Core/Database.php';
require_once APP_ROOT . '/app/Core/Security.php';
require_once APP_ROOT . '/app/Core/Router.php';
require_once APP_ROOT . '/app/Core/Auth.php';
require_once APP_ROOT . '/app/Core/Validator.php';
require_once APP_ROOT . '/app/Core/SeoService.php';
require_once APP_ROOT . '/app/Models/SiteRepository.php';
require_once APP_ROOT . '/app/Controllers/PublicController.php';
require_once APP_ROOT . '/app/Controllers/EnquiryController.php';

Security::sendHeaders();
Security::startSession();

if (!Database::isConfigured()) {
    http_response_code(503);
    $installUrl = App::e(App::url('/install.php'));
    echo "<!doctype html><html lang='en'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>UCHIYAT Setup Required</title></head><body style='font-family:system-ui,sans-serif;background:#F7F3EB;color:#222624;padding:3rem 1rem;max-width:640px;margin:auto;'><h1>UCHIYAT — Initial Setup</h1><p>Database connection is not configured yet. Please copy <code>.env.example</code> to <code>.env</code>, set your MySQL credentials, and run the <a href='{$installUrl}'>one-time secure installer</a>.</p></body></html>";
    exit;
}

$pdo = Database::connection();
$repo = new SiteRepository($pdo);
$controller = new PublicController($pdo, $repo);
$controller->dispatch(Router::currentPath());
