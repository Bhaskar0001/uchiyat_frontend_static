<?php
declare(strict_types=1);

final class Auth
{
    public static function user(): ?array
    {
        Security::startSession();
        if (empty($_SESSION['admin_id'])) {
            return null;
        }
        return [
            'id' => (int) $_SESSION['admin_id'],
            'name' => (string) ($_SESSION['admin_name'] ?? 'Super Admin'),
            'email' => (string) ($_SESSION['admin_email'] ?? ''),
        ];
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function requireAdmin(): array
    {
        $user = self::user();
        if ($user === null) {
            header('Location: ' . App::url('/admin/login.php'));
            exit;
        }
        return $user;
    }

    public static function attemptLogin(PDO $pdo, string $email, string $password): array
    {
        $email = strtolower(trim($email));
        if ($email === '' || $password === '') {
            return ['ok' => false, 'error' => 'Email and password are required.'];
        }

        $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if (!$admin) {
            return ['ok' => false, 'error' => 'Invalid email or password.'];
        }

        if (!empty($admin['locked_until']) && strtotime((string) $admin['locked_until']) > time()) {
            return ['ok' => false, 'error' => 'Too many failed attempts. Please wait 15 minutes before trying again.'];
        }

        if (!password_verify($password, (string) $admin['password_hash'])) {
            $attempts = (int) $admin['failed_attempts'] + 1;
            $lockedUntil = $attempts >= 5 ? date('Y-m-d H:i:s', time() + 900) : null;
            $upd = $pdo->prepare('UPDATE admins SET failed_attempts = ?, locked_until = ? WHERE id = ?');
            $upd->execute([$attempts, $lockedUntil, $admin['id']]);
            self::logActivity($pdo, (int) $admin['id'], 'login_failed', 'admins', (int) $admin['id'], 'Failed login attempt');
            return ['ok' => false, 'error' => 'Invalid email or password.'];
        }

        Security::startSession();
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_name'] = (string) $admin['name'];
        $_SESSION['admin_email'] = (string) $admin['email'];

        $upd = $pdo->prepare('UPDATE admins SET failed_attempts = 0, locked_until = NULL, last_login_at = NOW() WHERE id = ?');
        $upd->execute([$admin['id']]);
        self::logActivity($pdo, (int) $admin['id'], 'login_success', 'admins', (int) $admin['id'], 'Admin signed in');

        return ['ok' => true, 'admin' => $admin];
    }

    public static function logout(PDO $pdo): void
    {
        Security::startSession();
        $adminId = isset($_SESSION['admin_id']) ? (int) $_SESSION['admin_id'] : null;
        if ($adminId) {
            self::logActivity($pdo, $adminId, 'logout', 'admins', $adminId, 'Admin signed out');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function logActivity(PDO $pdo, ?int $adminId, string $action, ?string $entityType = null, ?int $entityId = null, ?string $details = null): void
    {
        try {
            $stmt = $pdo->prepare('INSERT INTO activity_logs (admin_id, action, entity_type, entity_id, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$adminId, $action, $entityType, $entityId, $details, Security::clientIp()]);
        } catch (Throwable $e) {
            App::logError('Activity log failed: ' . $e->getMessage());
        }
    }
}
