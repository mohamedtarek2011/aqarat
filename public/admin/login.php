<?php
/**
 * Admin Login Page
 */
require_once __DIR__ . '/../../src/bootstrap.php';

// Redirect if already logged in
if ($GLOBALS['auth']->check()) {
    redirect(url('admin/index.php'));
    exit;
}

// Set page variables
$meta_title = 'تسجيل دخول الإدارة - ' . setting('office_name', 'عقارات مصر');
$page_title = 'تسجيل دخول الإدارة';

// Instantiate controller
$controller = new App\Controllers\AdminController($GLOBALS['db']);

// Handle POST or show form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->login();
} else {
    // Render login view directly (no admin layout)
    $locale = app_locale();
    $dir = dir_attr();
    $lang = lang_attr();
    $primaryColor = get_primary_color();
    $secondaryColor = get_secondary_color();
    $officeName = get_office_name();
    $logo = get_logo();
    $csrfToken = csrf_token();

    // Include login view
    ob_start();
    require TEMPLATES_PATH . '/admin/login.php';
    $content = ob_get_clean();

    // Simple layout for login page
    ?>
    <!DOCTYPE html>
    <html lang="<?= e($lang) ?>" dir="<?= e($dir) ?>">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title><?= e($meta_title) ?></title>
        <meta name="robots" content="noindex, nofollow">

        <link rel="icon" href="<?= setting('favicon', '') ? upload_asset(setting('favicon', '')) : asset('images/favicon.ico') ?>">

        <style>
            :root {
                --primary-color: <?= e($primaryColor) ?>;
                --secondary-color: <?= e($secondaryColor) ?>;
            }
        </style>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=<?= date('YmdHis') ?>">
        <?php if ($dir === 'rtl'): ?>
        <link rel="stylesheet" href="<?= asset('css/rtl.css') ?>?v=<?= date('YmdHis') ?>">
        <?php endif; ?>
    </head>
    <body class="login-page">
        <?= $content ?>
        <script src="<?= asset('js/admin.js') ?>?v=<?= date('YmdHis') ?>"></script>
    </body>
    </html>
    <?php
}