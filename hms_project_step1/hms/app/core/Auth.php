<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Auth - session-based authentication + Role-Based Access Control (RBAC).
 */
final class Auth
{
    public static function login(array $user): void
    {
        // Regenerate session id on privilege change to prevent session fixation.
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['login_time'] = time();
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie('PHPSESSID', '', time() - 42000, $params['path'], $params['domain']);
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role(): ?string
    {
        return $_SESSION['role'] ?? null;
    }

    public static function user(): array
    {
        return [
            'id'        => $_SESSION['user_id']  ?? null,
            'username'  => $_SESSION['username'] ?? null,
            'role'      => $_SESSION['role']     ?? null,
            'full_name' => $_SESSION['full_name'] ?? null,
        ];
    }

    /** Guard: require login, otherwise redirect to /login */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    /**
     * Guard: require one of the given roles. Admin implicitly passes all checks.
     * Usage: Auth::requireRole(['admin', 'receptionist']);
     */
    public static function requireRole(array $roles): void
    {
        self::requireLogin();
        $role = self::role();
        if ($role !== 'admin' && !in_array($role, $roles, true)) {
            http_response_code(403);
            die('403 Forbidden — you do not have permission to access this resource.');
        }
    }
}
