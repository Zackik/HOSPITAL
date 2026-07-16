<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Csrf;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/login', ['error' => $this->flash('error')], 'layouts/guest');
    }

    public function login(): void
    {
        Csrf::verifyOrFail();

        $username = $this->input('username');
        $password = $this->input('password');

        $userModel = new User();
        $user = $userModel->findByUsername((string) $username);

        // Always run password_verify (even on missing user) to reduce timing
        // side-channels that reveal whether a username exists.
        $hash = $user['password_hash'] ?? '$2y$10$invalidsaltinvalidsaltinvalidsaltinva';
        $valid = password_verify((string) $password, $hash);

        $this->logAttempt($username, $valid);

        if (!$user || !$valid || (int) $user['is_active'] !== 1) {
            $this->flash('error', 'Invalid username/email or password.');
            $this->redirect('/login');
            return;
        }

        Auth::login($user);
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }

    private function logAttempt(?string $username, bool $success): void
    {
        try {
            $db = \App\Core\Database::connection();
            $stmt = $db->prepare(
                'INSERT INTO audit_logs (user_id, action, description, ip_address) VALUES (NULL, :action, :desc, :ip)'
            );
            $stmt->execute([
                'action' => $success ? 'LOGIN_SUCCESS' : 'LOGIN_FAILED',
                'desc'   => 'Attempt for username: ' . (string) $username,
                'ip'     => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            ]);
        } catch (\Throwable $e) {
            error_log('Audit log failed: ' . $e->getMessage());
        }
    }
}
