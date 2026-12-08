<?php

namespace App\Core;

/**
 * CSRF Protection
 */
class CSRF
{
    private string $tokenName;

    public function __construct()
    {
        $this->tokenName = $_ENV['CSRF_TOKEN_NAME'] ?? '_token';
    }

    public function getTokenName(): string
    {
        return $this->tokenName;
    }

    public function generateToken(): string
    {
        $token = bin2hex(random_bytes(32));
        \App\Core\Session::setCsrfToken($token);
        return $token;
    }

    public function getToken(): string
    {
        $token = \App\Core\Session::getCsrfToken();
        if (!$token) {
            $token = $this->generateToken();
        }
        return $token;
    }

    public function verify(?string $token = null): bool
    {
        $sessionToken = \App\Core\Session::getCsrfToken();

        if (!$sessionToken) {
            return false;
        }

        $token = $token ?? ($_POST[$this->tokenName] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

        if (!$token) {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }

    public function verifyOrFail(?string $token = null): void
    {
        if (!$this->verify($token)) {
            http_response_code(419);
            if (is_ajax()) {
                json_response(['success' => false, 'message' => __('CSRF token mismatch')], 419);
            } else {
                die(__('CSRF token mismatch. Please refresh the page and try again.'));
            }
        }
    }

    public function input(): string
    {
        return '<input type="hidden" name="' . $this->getTokenName() . '" value="' . $this->getToken() . '">';
    }

    public function metaTag(): string
    {
        return '<meta name="csrf-token" content="' . $this->getToken() . '">';
    }
}