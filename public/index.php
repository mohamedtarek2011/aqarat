<?php
/**
 * Homepage - Main Entry Point
 */
require_once __DIR__ . '/../src/bootstrap.php';

// Set page variables
$page_title = setting('meta_title', 'عقارات مصر - أفضل العروض العقارية في مصر');
$meta_description = setting('meta_description', 'ابحث عن شقتك أو فيلاك المثالية في القاهرة، الجيزة، الإسكندرية، الساحل الشمالي، والعاصمة الإدارية. عروض بيع وإيجار يومية.');

// Instantiate controller and render
$controller = new App\Controllers\HomeController($GLOBALS['db']);
$controller->index();