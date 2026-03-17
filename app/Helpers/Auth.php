<?php
/**
 * Authentication Helper
 */

namespace App\Helpers;

class Auth
{
    public static function init(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $config = require __DIR__ . '/../../config/app.php';
            session_name($config['session_name']);
            ini_set('session.gc_maxlifetime', $config['session_lifetime']);
            session_start();
        }
    }

    public static function attempt(string $email, string $password): bool
    {
        $db = Database::getInstance();
        $user = $db->fetch(
            "SELECT u.*, c.name as company_name, c.business_type, b.name as branch_name
             FROM users u
             JOIN companies c ON u.company_id = c.id
             LEFT JOIN branches b ON u.branch_id = b.id
             WHERE u.email = ? AND u.is_active = 1",
            [$email]
        );

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            $_SESSION['user'] = $user;
            $_SESSION['company_id'] = $user['company_id'];
            $_SESSION['branch_id'] = $user['branch_id'];
            $_SESSION['business_type'] = $user['business_type'];

            $db->update('users', ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$user['id']]);

            return true;
        }

        return false;
    }

    public static function check(): bool
    {
        self::init();
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public static function companyId(): ?int
    {
        return $_SESSION['company_id'] ?? null;
    }

    public static function branchId(): ?int
    {
        return $_SESSION['branch_id'] ?? null;
    }

    public static function businessType(): string
    {
        return $_SESSION['business_type'] ?? 'hybrid';
    }

    public static function role(): string
    {
        return $_SESSION['user']['role'] ?? 'cashier';
    }

    public static function hasRole(string ...$roles): bool
    {
        return in_array(self::role(), $roles);
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function logout(): void
    {
        self::init();
        session_destroy();
        $_SESSION = [];
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    public static function requireRole(string ...$roles): void
    {
        self::requireLogin();
        if (!self::hasRole(...$roles)) {
            http_response_code(403);
            echo 'Access Denied';
            exit;
        }
    }
}
