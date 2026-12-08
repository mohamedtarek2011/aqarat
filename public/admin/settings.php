<?php
/**
 * Admin Settings Page
 */
require_once __DIR__ . '/../../src/bootstrap.php';

require_admin();

// Set page variables
$page_title = 'إعدادات الموقع';
$page_subtitle = 'إدارة إعدادات المكتب، المظهر، اللغة، والسيو';

// Instantiate controller and render
$controller = new App\Controllers\AdminController($GLOBALS['db']);
$controller->settings();