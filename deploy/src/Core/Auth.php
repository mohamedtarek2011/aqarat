<?php

namespace App\Core;

use App\Models\User;

/**
 * Authentication management
 */
class Auth
{
    private \App\Core\Database $db;
    private ?array $user = null;
    private bool $checked = false;

    public function __construct(\App\Core\Database $db)
    {
        $this->db = $db;
    }

    public function check(): bool
    {
        if ($this->checked) {
            return $this->user !== null;
        }

        $this->checked = true;

        if (\App\Core\Session::has('user_id')) {
            $userId = \App\Core\Session::get('user_id');
            $this->user = $this->getUserById($userId);
        }

        return $this->user !== null;
    }

    public function user(): ?array
    {
        $this->check();
        return $this->user;
    }

    public function id(): ?int
    {
        $user = $this->user();
        return $user['id'] ?? null;
    }

    public function attempt(string $username, string $password): bool
    {
        $user = $this->getUserByUsername($username);

        if (!$user) {
            $this->recordFailedAttempt($username);
            return false;
        }

        // Check if account is locked
        if ($this->isLocked($user)) {
            return false;
        }

        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            $this->recordFailedAttempt($username, $user['id']);
            return false;
        }

        // Check if password needs rehash
        if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT, ['cost' => (int)($_ENV['BCRYPT_COST'] ?? 12)])) {
            $newHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => (int)($_ENV['BCRYPT_COST'] ?? 12)]);
            $this->db->update('users', ['password_hash' => $newHash], 'id = :id', ['id' => $user['id']]);
        }

        // Reset failed attempts on successful login
        $this->resetFailedAttempts($user['id']);

        // Regenerate session ID for security
        \App\Core\Session::regenerate();

        // Store user in session
        \App\Core\Session::set('user_id', $user['id']);
        \App\Core\Session::set('user_role', $user['role']);

        $this->user = $user;
        $this->checked = true;

        return true;
    }

    public function login(array $user): void
    {
        \App\Core\Session::regenerate();
        \App\Core\Session::set('user_id', $user['id']);
        \App\Core\Session::set('user_role', $user['role']);
        $this->user = $user;
        $this->checked = true;
    }

    public function logout(): void
    {
        \App\Core\Session::destroy();
        $this->user = null;
        $this->checked = false;
    }

    public function mustChangePassword(): bool
    {
        $user = $this->user();
        return $user && (bool)$user['must_change_password'];
    }

    public function changePassword(int $userId, string $newPassword): bool
    {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => (int)($_ENV['BCRYPT_COST'] ?? 12)]);
        $result = $this->db->update('users', [
            'password_hash' => $hash,
            'must_change_password' => 0
        ], 'id = :id', ['id' => $userId]);

        if ($result && $this->user && $this->user['id'] === $userId) {
            $this->user['password_hash'] = $hash;
            $this->user['must_change_password'] = 0;
        }

        return $result > 0;
    }

    private function getUserById(int $id): ?array
    {
        return $this->db->fetch('SELECT * FROM users WHERE id = :id', ['id' => $id]);
    }

    private function getUserByUsername(string $username): ?array
    {
        return $this->db->fetch('SELECT * FROM users WHERE username = :username', ['username' => $username]);
    }

    private function isLocked(array $user): bool
    {
        if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
            return true;
        }
        return false;
    }

    private function recordFailedAttempt(string $username, ?int $userId = null): void
    {
        $attempts = (int)($_ENV['RATE_LIMIT_ATTEMPTS'] ?? 5);
        $lockoutMinutes = (int)($_ENV['RATE_LIMIT_LOCKOUT_MINUTES'] ?? 15);

        if ($userId) {
            $user = $this->getUserById($userId);
            if ($user) {
                $newAttempts = $user['failed_attempts'] + 1;
                $updateData = ['failed_attempts' => $newAttempts];

                if ($newAttempts >= $attempts) {
                    $updateData['locked_until'] = date('Y-m-d H:i:s', time() + $lockoutMinutes * 60);
                }

                $this->db->update('users', $updateData, 'id = :id', ['id' => $userId]);
            }
        }
    }

    private function resetFailedAttempts(int $userId): void
    {
        $this->db->update('users', [
            'failed_attempts' => 0,
            'locked_until' => null
        ], 'id = :id', ['id' => $userId]);
    }
}