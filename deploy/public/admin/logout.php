<?php
/**
 * Admin Logout
 */
require_once __DIR__ . '/../../src/bootstrap.php';

$controller = new App\Controllers\AdminController($GLOBALS['db']);
$controller->logout();