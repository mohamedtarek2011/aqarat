<?php
/**
 * API: Filter Options (types, cities, transactions, etc.)
 */
require_once __DIR__ . '/../../src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$controller = new App\Controllers\ApiController($GLOBALS['db']);
$controller->filterOptions();