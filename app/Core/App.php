<?php
declare(strict_types=1);

final class App
{
    private static array $env = [];
    private static string $basePath = '';
    private static bool $initialized = false;

    public static function init(): void
    {
        if (self::$initialized) {
            return;
        }
        self::$initialized = true;

        self::loadEnv(APP_ROOT . '/.env');

        $tz = self::env('APP_TIMEZONE', 'Asia/Kolkata');
        if ($tz !== '') {
            @date_default_timezone_set($tz);
        }

        $debug = self::env('APP_DEBUG', 'false') === 'true';
        ini_set('display_errors', $debug ? '1' : '0');
        error_reporting($debug ? E_ALL : E_ALL & ~E_DEPRECATED & ~E_STRICT);

        set_exception_handler([self::class, 'handleException']);

        self::$basePath = self::detectBasePath();
    }

    private static function loadEnv(string $path): void
    {
        if (!is_file($path) || !is_readable($path)) {
            return;
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            $pos = strpos($trimmed, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($trimmed, 0, $pos));
            $val = trim(substr($trimmed, $pos + 1));
            $val = trim($val, "\"'");
            self::$env[$key] = $val;
        }
    }

    public static function env(string $key, string $default = ''): string
    {
        if (array_key_exists($key, self::$env)) {
            return self::$env[$key];
        }
        $val = getenv($key);
        return $val !== false ? (string) $val : $default;
    }

    private static function detectBasePath(): string
    {
        $configured = trim(self::env('APP_BASE_URL', ''));
        if ($configured !== '') {
            $parsed = parse_url($configured, PHP_URL_PATH);
            $path = $parsed !== null ? rtrim($parsed, '/') : rtrim($configured, '/');
            return $path === '/' ? '' : $path;
        }

        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $dir = str_replace('\\', '/', dirname($scriptName));
        // If invoked from /admin/*.php, strip /admin
        if (str_ends_with($dir, '/admin')) {
            $dir = substr($dir, 0, -6);
        }
        $dir = rtrim($dir, '/');
        return $dir === '' || $dir === '.' ? '' : $dir;
    }

    public static function basePath(): string
    {
        return self::$basePath;
    }

    public static function url(string $path = '/'): string
    {
        if (preg_match('#^https?://#i', $path) || str_starts_with($path, 'mailto:') || str_starts_with($path, 'tel:')) {
            return $path;
        }
        $clean = '/' . ltrim($path, '/');
        if ($clean === '//') {
            $clean = '/';
        }
        return self::$basePath . $clean;
    }

    public static function absoluteUrl(string $path = '/'): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . '://' . $host . self::url($path);
    }

    public static function asset(string $path): string
    {
        return self::url('/assets/' . ltrim($path, '/'));
    }

    public static function uploadUrl(string $path): string
    {
        return self::url('/uploads/' . ltrim($path, '/'));
    }

    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function logError(string $message): void
    {
        $logDir = APP_ROOT . '/storage/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        @file_put_contents($logDir . '/app.log', $line, FILE_APPEND | LOCK_EX);
    }

    public static function handleException(Throwable $e): void
    {
        self::logError($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        if (self::env('APP_DEBUG', 'false') === 'true') {
            http_response_code(500);
            echo '<pre>' . self::e($e->getMessage() . "\n" . $e->getTraceAsString()) . '</pre>';
            return;
        }
        http_response_code(500);
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Service Unavailable</title></head><body style="font-family:sans-serif;padding:2rem;max-width:600px;margin:auto;"><h1>Temporary Issue</h1><p>We are experiencing a temporary technical issue. Please try again shortly or reach us on WhatsApp at +91 7906681573.</p></body></html>';
    }
}
