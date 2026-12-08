<?php

namespace App\Models;

use App\Core\Database;

/**
 * User model for admin authentication
 */
class User
{
    private Database $db;
    private string $table = 'users';

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Get user by ID
     */
    public function findById(int $id): ?array
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id = :id", ['id' => $id]);
    }

    /**
     * Get user by username
     */
    public function findByUsername(string $username): ?array
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE username = :username", ['username' => $username]);
    }

    /**
     * Get all users (for admin management)
     */
    public function getAll(): array
    {
        return $this->db->fetchAll("SELECT id, username, role, must_change_password, failed_attempts, locked_until, created_at FROM {$this->table} ORDER BY created_at DESC");
    }

    /**
     * Create a new user
     */
    public function create(string $username, string $password, string $role = 'admin', bool $mustChangePassword = true): int
    {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => (int)($_ENV['BCRYPT_COST'] ?? 12)]);

        return $this->db->insert($this->table, [
            'username' => $username,
            'password_hash' => $hash,
            'role' => $role,
            'must_change_password' => $mustChangePassword ? 1 : 0,
            'failed_attempts' => 0,
            'locked_until' => null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Update user
     */
    public function update(int $id, array $data): bool
    {
        $allowedFields = ['username', 'role', 'must_change_password'];
        $updateData = [];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            return false;
        }

        return $this->db->update($this->table, $updateData, 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Update user password
     */
    public function updatePassword(int $id, string $newPassword): bool
    {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => (int)($_ENV['BCRYPT_COST'] ?? 12)]);

        return $this->db->update($this->table, [
            'password_hash' => $hash,
            'must_change_password' => 0,
        ], 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Delete user
     */
    public function delete(int $id): bool
    {
        return $this->db->delete($this->table, 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $username, string $password): bool
    {
        $user = $this->findByUsername($username);
        if (!$user) {
            return false;
        }

        return password_verify($password, $user['password_hash']);
    }

    /**
     * Check if username exists
     */
    public function usernameExists(string $username, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE username = :username";
        $params = ['username' => $username];

        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        return (int)$this->db->fetchColumn($sql, $params) > 0;
    }
}