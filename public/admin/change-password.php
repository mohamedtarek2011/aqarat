<?php
/**
 * Admin Change Password Page
 */
require_once __DIR__ . '/../../src/bootstrap.php';

require_admin();

// Set page variables
$page_title = 'تغيير كلمة المرور';
$page_subtitle = 'تحديث كلمة مرور حسابك';

// Instantiate controller and render
$controller = new App\Controllers\AdminController($GLOBALS['db']);
$controller->changePassword();