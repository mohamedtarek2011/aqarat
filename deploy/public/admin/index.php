<?php
/**
 * Admin Dashboard
 */
require_once __DIR__ . '/../../src/bootstrap.php';

require_admin();

// Set page variables
$page_title = 'لوحة التحكم';
$page_subtitle = 'مرحباً بك في لوحة تحكم ' . setting('office_name', 'عقارات مصر');
$page_actions = '<a href="' . url('admin/property-form.php') . '" class="btn btn-primary">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <line x1="12" y1="5" x2="12" y2="19"/>
        <line x1="5" y1="12" x2="19" y2="12"/>
    </svg>
    <span>إضافة عقار</span>
</a>';

// Instantiate controller and render
$controller = new App\Controllers\AdminController($GLOBALS['db']);
$controller->dashboard();