<?php

namespace App\Core;

/**
 * Secure session management
 */
class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public static function set(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    public static function forget(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function flush(): void
    {
        self::start();
        $_SESSION = [];
    }

    public static function destroy(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    public static function getId(): string
    {
        self::start();
        return session_id();
    }

    // Flash messages
    public static function flash(string $key, string $message): void
    {
        self::start();
        $_SESSION['flash'][$key] = $message;
    }

    public static function getFlash(string $key): ?string
    {
        self::start();
        $message = $_SESSION['flash'][$key] ?? null;
        if ($message !== null) {
            unset($_SESSION['flash'][$key]);
        }
        return $message;
    }

    public static function hasFlash(string $key): bool
    {
        self::start();
        return isset($_SESSION['flash'][$key]);
    }

    // Old input for form repopulation
    public static function setOld(array $data): void
    {
        self::start();
        $_SESSION['old'] = $data;
    }

    public static function getOld(string $key, mixed $default = ''): mixed
    {
        self::start();
        return $_SESSION['old'][$key] ?? $default;
    }

    public static function clearOld(): void
    {
        self::start();
        unset($_SESSION['old']);
    }

    // CSRF token storage
    public static function setCsrfToken(string $token): void
    {
        self::start();
        $_SESSION['csrf_token'] = $token;
    }

    public static function getCsrfToken(): ?string
    {
        self::start();
        return $_SESSION['csrf_token'] ?? null;
    }
}