<?php
declare(strict_types=1);

final class Router
{
    public static function currentPath(): string
    {
        // Support fallback query route when Apache mod_rewrite is unavailable
        if (isset($_GET['route']) && is_string($_GET['route'])) {
            $route = '/' . ltrim(trim($_GET['route']), '/');
            if ($route === '//') {
                return '/';
            }
            $trimmed = rtrim($route, '/');
            return $trimmed !== '' ? $trimmed : '/';
        }

        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = App::basePath();
        if ($base !== '' && str_starts_with($uriPath, $base)) {
            $uriPath = substr($uriPath, strlen($base));
        }

        $uriPath = '/' . ltrim($uriPath, '/');
        if ($uriPath === '/index.php') {
            return '/';
        }
        return $uriPath === '/' ? '/' : rtrim($uriPath, '/');
    }

    public static function handleRedirect(PDO $pdo, string $path): bool
    {
        try {
            $stmt = $pdo->prepare('SELECT target_url, status_code FROM redirects WHERE source_path = ? AND is_active = 1 LIMIT 1');
            $stmt->execute([$path]);
            $row = $stmt->fetch();
            if ($row) {
                $code = in_array((int) $row['status_code'], [301, 302], true) ? (int) $row['status_code'] : 301;
                $target = preg_match('#^https?://#i', $row['target_url'])
                    ? $row['target_url']
                    : App::url($row['target_url']);
                header('Location: ' . $target, true, $code);
                return true;
            }
        } catch (Throwable $e) {
            // Ignore redirect lookup errors during setup
        }
        return false;
    }
}
