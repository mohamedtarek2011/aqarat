<?php

namespace App\Core;

/**
 * Rate limiting for login attempts and API calls
 */
class RateLimiter
{
    private \App\Core\Database $db;
    private int $maxAttempts;
    private int $lockoutMinutes;
    private string $table = 'rate_limits';

    public function __construct(\App\Core\Database $db)
    {
        $this->db = $db;
        $this->maxAttempts = (int)($_ENV['RATE_LIMIT_ATTEMPTS'] ?? 5);
        $this->lockoutMinutes = (int)($_ENV['RATE_LIMIT_LOCKOUT_MINUTES'] ?? 15);

        // Ensure table exists (for login rate limiting)
        $this->ensureTableExists();
    }

    /**
     * Check if an identifier is rate limited
     */
    public function isLimited(string $identifier, string $type = 'login'): bool
    {
        $record = $this->db->fetch(
            "SELECT * FROM {$this->table} WHERE identifier = :identifier AND type = :type",
            ['identifier' => $identifier, 'type' => $type]
        );

        if (!$record) {
            return false;
        }

        // Check if lockout has expired
        if ($record['locked_until'] && strtotime($record['locked_until']) > time()) {
            return true;
        }

        // If lockout expired, reset the record
        if ($record['locked_until']) {
            $this->reset($identifier, $type);
            return false;
        }

        // Check if attempts exceeded
        return $record['attempts'] >= $this->maxAttempts;
    }

    /**
     * Record a failed attempt
     */
    public function recordAttempt(string $identifier, string $type = 'login'): int
    {
        $record = $this->db->fetch(
            "SELECT * FROM {$this->table} WHERE identifier = :identifier AND type = :type",
            ['identifier' => $identifier, 'type' => $type]
        );

        if (!$record) {
            $this->db->insert($this->table, [
                'identifier' => $identifier,
                'type' => $type,
                'attempts' => 1,
                'locked_until' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            return 1;
        }

        $newAttempts = $record['attempts'] + 1;
        $lockedUntil = null;

        if ($newAttempts >= $this->maxAttempts) {
            $lockedUntil = date('Y-m-d H:i:s', time() + $this->lockoutMinutes * 60);
        }

        $this->db->update($this->table, [
            'attempts' => $newAttempts,
            'locked_until' => $lockedUntil,
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = :id', ['id' => $record['id']]);

        return $newAttempts;
    }

    /**
     * Record a successful attempt (reset counter)
     */
    public function recordSuccess(string $identifier, string $type = 'login'): void
    {
        $this->reset($identifier, $type);
    }

    /**
     * Reset rate limit for an identifier
     */
    public function reset(string $identifier, string $type = 'login'): void
    {
        $this->db->delete($this->table, 'identifier = :identifier AND type = :type', [
            'identifier' => $identifier,
            'type' => $type,
        ]);
    }

    /**
     * Get remaining attempts
     */
    public function getRemainingAttempts(string $identifier, string $type = 'login'): int
    {
        $record = $this->db->fetch(
            "SELECT * FROM {$this->table} WHERE identifier = :identifier AND type = :type",
            ['identifier' => $identifier, 'type' => $type]
        );

        if (!$record) {
            return $this->maxAttempts;
        }

        if ($record['locked_until'] && strtotime($record['locked_until']) > time()) {
            return 0;
        }

        return max(0, $this->maxAttempts - $record['attempts']);
    }

    /**
     * Get lockout time remaining in seconds
     */
    public function getLockoutTimeRemaining(string $identifier, string $type = 'login'): int
    {
        $record = $this->db->fetch(
            "SELECT locked_until FROM {$this->table} WHERE identifier = :identifier AND type = :type",
            ['identifier' => $identifier, 'type' => $type]
        );

        if (!$record || !$record['locked_until']) {
            return 0;
        }

        $remaining = strtotime($record['locked_until']) - time();
        return max(0, $remaining);
    }

    /**
     * Get lockout time remaining in minutes (rounded up)
     */
    public function getLockoutMinutesRemaining(string $identifier, string $type = 'login'): int
    {
        $seconds = $this->getLockoutTimeRemaining($identifier, $type);
        return (int)ceil($seconds / 60);
    }

    /**
     * Clean up expired rate limit records
     */
    public function cleanupExpired(): int
    {
        $sql = "DELETE FROM {$this->table} WHERE locked_until IS NOT NULL AND locked_until < :now";
        $stmt = $this->db->query($sql, ['now' => date('Y-m-d H:i:s')]);
        return $stmt->rowCount();
    }

    /**
     * Ensure rate_limits table exists
     */
    private function ensureTableExists(): void
    {
        try {
            $this->db->query("
                CREATE TABLE IF NOT EXISTS {$this->table} (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    identifier VARCHAR(255) NOT NULL,
                    type VARCHAR(50) NOT NULL DEFAULT 'login',
                    attempts INT NOT NULL DEFAULT 0,
                    locked_until DATETIME NULL,
                    created_at DATETIME NOT NULL,
                    updated_at DATETIME NOT NULL,
                    UNIQUE KEY unique_identifier_type (identifier, type),
                    INDEX idx_locked_until (locked_until)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        } catch (\Exception $e) {
            // Table might already exist or permissions issue
            error_log("RateLimiter table creation: " . $e->getMessage());
        }
    }
}