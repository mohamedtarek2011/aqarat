<?php
/**
 * Admin Messages - Mini CRM
 */
require_once __DIR__ . '/../../src/bootstrap.php';

require_admin();

// Set page variables
$page_title = 'رسائل الزوار';
$page_subtitle = 'إدارة رسائل التواصل وطلبات المعاينة';
$page_actions = '
    <a href="' . url('admin/export-messages.php') . '" class="btn btn-secondary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
        <span>تصدير CSV</span>
    </a>
';

// Instantiate controller and render
$controller = new App\Controllers\AdminController($GLOBALS['db']);
$controller->messages();