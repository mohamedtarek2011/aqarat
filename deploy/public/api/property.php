<?php
/**
 * API: Single Property Details
 */
require_once __DIR__ . '/../../src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    json_response(['success' => false, 'message' => __('معرف العقار مطلوب')], 400);
}

$controller = new App\Controllers\ApiController($GLOBALS['db']);
$controller->property($id);