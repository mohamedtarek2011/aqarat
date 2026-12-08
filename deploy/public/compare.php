<?php
/**
 * Compare Properties Page
 */
require_once __DIR__ . '/../src/bootstrap.php';

$controller = new App\Controllers\PropertyController($GLOBALS['db']);
$controller->compare();