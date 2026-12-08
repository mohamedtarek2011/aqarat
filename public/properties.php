<?php
/**
 * Properties Listing Page
 */
require_once __DIR__ . '/../src/bootstrap.php';

// Instantiate controller and render
$controller = new App\Controllers\PropertyController($GLOBALS['db']);
$controller->index();