<?php
declare(strict_types=1);

final class Security
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $sessionName = App::env('SESSION_NAME', 'uchiyat_session');
        $isSecure = App::env('SESSION_SECURE', 'false') === 'true'
            || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

        session_name($sessionName);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => App::basePath() !== '' ? App::basePath() . '/' : '/',
            'domain' => '',
            'secure' => $isSecure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        session_start();
    }

    public static function sendHeaders(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }

    public static function csrfToken(): string
    {
        self::startSession();
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . App::e(self::csrfToken()) . '">';
    }

    public static function verifyCsrf(?string $token): bool
    {
        self::startSession();
        if (empty($_SESSION['_csrf_token']) || !is_string($token) || $token === '') {
            return false;
        }
        return hash_equals($_SESSION['_csrf_token'], $token);
    }

    public static function clientIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public static function ipHash(): string
    {
        $secret = App::env('APP_SECRET', 'uchiyat-default-secret');
        return hash_hmac('sha256', self::clientIp(), $secret);
    }

    public static function checkRateLimit(string $bucket, int $maxAttempts = 5, int $windowSeconds = 600): bool
    {
        $dir = APP_ROOT . '/storage/logs/ratelimit';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $key = hash('sha256', $bucket . '|' . self::clientIp());
        $file = $dir . '/' . $key . '.json';
        $now = time();
        $attempts = [];

        if (is_file($file)) {
            $raw = @file_get_contents($file);
            $decoded = $raw ? json_decode($raw, true) : null;
            if (is_array($decoded)) {
                $attempts = array_values(array_filter($decoded, static fn($ts) => is_int($ts) && ($now - $ts) < $windowSeconds));
            }
        }

        if (count($attempts) >= $maxAttempts) {
            return false;
        }

        $attempts[] = $now;
        @file_put_contents($file, json_encode($attempts), LOCK_EX);
        return true;
    }

    public static function safeRedirectUrl(string $url, string $fallback = '/'): string
    {
        $url = trim($url);
        if ($url === '' || str_contains($url, "\n") || str_contains($url, "\r")) {
            return App::url($fallback);
        }
        if (str_starts_with($url, '/')) {
            return App::url($url);
        }
        return App::url($fallback);
    }
}
