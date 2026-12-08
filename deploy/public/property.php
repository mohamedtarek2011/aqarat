<?php
/**
 * Property Detail Page - Supports clean URLs via slug
 */
require_once __DIR__ . '/../src/bootstrap.php';

// Get property ID or slug
$slug = $_GET['slug'] ?? null;
$id = $_GET['id'] ?? null;

if (!$slug && !$id) {
    http_response_code(404);
    require TEMPLATES_PATH . '/errors/404.php';
    exit;
}

// Instantiate controller and render
$controller = new App\Controllers\PropertyController($GLOBALS['db']);
$controller->show($slug ?? $id);