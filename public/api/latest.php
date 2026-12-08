<?php
/**
 * API: Latest Properties
 */
require_once __DIR__ . '/../../src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$controller = new App\Controllers\ApiController($GLOBALS['db']);
$controller->latest();