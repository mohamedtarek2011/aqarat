<?php

/**
 * Bootstrap file - Application initialization
 * This file is included at the start of every request
 */

// Define base paths
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('SRC_PATH', BASE_PATH . '/src');
define('TEMPLATES_PATH', BASE_PATH . '/templates');
define('LANG_PATH', BASE_PATH . '/lang');
define('DATABASE_PATH', BASE_PATH . '/database');

// Load Composer autoloader
require_once BASE_PATH . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
$dotenv->safeLoad();

// Set PHP configuration
ini_set('display_errors', $_ENV['APP_DEBUG'] === 'true' ? '1' : '0');
ini_set('display_startup_errors', $_ENV['APP_DEBUG'] === 'true' ? '1' : '0');
error_reporting(E_ALL);

// Set default timezone
date_default_timezone_set('Africa/Cairo');

// Set internal encoding
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

// Start session with secure settings
$sessionLifetime = (int)($_ENV['SESSION_LIFETIME'] ?? 120);
$sessionSecure = $_ENV['SESSION_SECURE'] === 'true';
$sessionHttpOnly = $_ENV['SESSION_HTTP_ONLY'] === 'true';
$sessionSameSite = $_ENV['SESSION_SAME_SITE'] ?? 'Strict';

session_set_cookie_params([
    'lifetime' => $sessionLifetime * 60,
    'path' => '/',
    'domain' => '',
    'secure' => $sessionSecure,
    'httponly' => $sessionHttpOnly,
    'samesite' => $sessionSameSite,
]);

session_start();

// Regenerate session ID periodically for security
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

// Load core classes
require_once SRC_PATH . '/Core/Database.php';
require_once SRC_PATH . '/Core/Session.php';
require_once SRC_PATH . '/Core/CSRF.php';
require_once SRC_PATH . '/Core/Auth.php';
require_once SRC_PATH . '/Core/Validator.php';
require_once SRC_PATH . '/Core/Upload.php';
require_once SRC_PATH . '/Core/I18n.php';
require_once SRC_PATH . '/Core/RateLimiter.php';

// Load models
require_once SRC_PATH . '/Models/Setting.php';
require_once SRC_PATH . '/Models/Property.php';
require_once SRC_PATH . '/Models/User.php';

// Load helpers
require_once SRC_PATH . '/helpers.php';

// Initialize global objects
$database = App\Core\Database::getInstance();
$csrf = new App\Core\CSRF();
$auth = new App\Core\Auth($database);
$i18n = new App\Core\I18n();
$rateLimiter = new App\Core\RateLimiter($database);

// Make them globally accessible (if needed)
$GLOBALS['db'] = $database;
$GLOBALS['csrf'] = $csrf;
$GLOBALS['auth'] = $auth;
$GLOBALS['i18n'] = $i18n;
$GLOBALS['rateLimiter'] = $rateLimiter;

// Load application settings from database
try {
    $settingModel = new App\Models\Setting($database);
    $settings = $settingModel->getAll();
    if (is_array($settings)) {
        // getAll() returns associative array [key => value], not array of rows
        foreach ($settings as $key => $value) {
            $GLOBALS['settings'][$key] = $value;
        }
    }
} catch (Exception $e) {
    // Settings table might not exist yet during installation
    $GLOBALS['settings'] = [];
}

// Helper function to get setting
if (!function_exists('setting')) {
    function setting(string $key, $default = null) {
        return $GLOBALS['settings'][$key] ?? $default;
    }
}

// Helper function for translation
if (!function_exists('__')) {
    function __(string $key, array $replace = []): string {
        global $i18n;
        return $i18n->translate($key, $replace);
    }
}

// Helper function for asset URL
if (!function_exists('asset')) {
    function asset(string $path): string {
        $baseUrl = rtrim($_ENV['APP_URL'] ?? '', '/');
        return $baseUrl . '/' . ltrim($path, '/');
    }
}

// Helper function for upload URL
if (!function_exists('upload_url')) {
    function upload_url(string $filename): string {
        return asset('uploads/' . $filename);
    }
}

// Helper function to check if user is admin
if (!function_exists('is_admin')) {
    function is_admin(): bool {
        global $auth;
        return $auth->check() && $auth->user()['role'] === 'admin';
    }
}

// Helper function to require admin authentication
if (!function_exists('require_admin')) {
    function require_admin(): void {
        global $auth;
        if (!$auth->check() || $auth->user()['role'] !== 'admin') {
            header('Location: ' . asset('admin/login.php'));
            exit;
        }
    }
}

// Helper function to generate CSRF field
if (!function_exists('csrf_field')) {
    function csrf_field(): string {
        global $csrf;
        return '<input type="hidden" name="' . $csrf->getTokenName() . '" value="' . $csrf->getToken() . '">';
    }
}

// Helper function to verify CSRF token
if (!function_exists('csrf_verify')) {
    function csrf_verify(): bool {
        global $csrf;
        return $csrf->verify();
    }
}

// Helper function for old input (form repopulation)
if (!function_exists('old')) {
    function old(string $key, $default = ''): string {
        return $_SESSION['old'][$key] ?? $default;
    }
}

// Helper function to set old input
if (!function_exists('set_old')) {
    function set_old(array $data): void {
        $_SESSION['old'] = $data;
    }
}

// Helper function to clear old input
if (!function_exists('clear_old')) {
    function clear_old(): void {
        unset($_SESSION['old']);
    }
}

// Helper function for flash messages
if (!function_exists('flash')) {
    function flash(string $key, ?string $message = null): ?string {
        if ($message !== null) {
            $_SESSION['flash'][$key] = $message;
            return null;
        }
        $message = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $message;
    }
}

// Helper function to check if request is AJAX
if (!function_exists('is_ajax')) {
    function is_ajax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}

// Helper function for JSON response
if (!function_exists('json_response')) {
    function json_response(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

// Helper function to redirect with flash
if (!function_exists('redirect_with')) {
    function redirect_with(string $url, string $type, string $message): void {
        flash($type, $message);
        header('Location: ' . $url);
        exit;
    }
}

// Helper function to format price
if (!function_exists('format_price')) {
    function format_price(float $price, ?string $currency = null): string {
        $currency = $currency ?? setting('currency', 'EGP');
        $symbol = setting('currency_symbol', 'ج.م');
        $locale = app_locale();

        // Use number_format instead of NumberFormatter (intl extension not required)
        $formatted = number_format($price, 0, '.', ',');

        return $formatted . ' ' . $symbol;
    }
}

// Helper function to get current locale
if (!function_exists('app_locale')) {
    function app_locale(): string {
        global $i18n;
        return $i18n->getLocale();
    }
}

// Helper function to check RTL
if (!function_exists('is_rtl')) {
    function is_rtl(): bool {
        return app_locale() === 'ar';
    }
}

// Helper function for direction attribute
if (!function_exists('dir_attr')) {
    function dir_attr(): string {
        return is_rtl() ? 'rtl' : 'ltr';
    }
}

// Helper function for lang attribute
if (!function_exists('lang_attr')) {
    function lang_attr(): string {
        return app_locale();
    }
}

// Helper function to escape output
if (!function_exists('e')) {
    function e(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// Helper function for textarea escape
if (!function_exists('e_textarea')) {
    function e_textarea(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

// Helper function for attribute escape
if (!function_exists('e_attr')) {
    function e_attr(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}