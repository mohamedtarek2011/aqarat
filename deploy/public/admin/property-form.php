<?php
/**
 * Admin Property Form (Create/Edit)
 */
require_once __DIR__ . '/../../src/bootstrap.php';

require_admin();

// Get property ID for edit mode
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$isEdit = $id !== null;

// Set page variables
$page_title = $isEdit ? 'تعديل العقار' : 'إضافة عقار جديد';
$page_subtitle = $isEdit ? 'تحديث بيانات العقار' : 'إدخال بيانات العقار الجديد';

// Instantiate controller and render
$controller = new App\Controllers\AdminController($GLOBALS['db']);
$controller->propertyForm($id);