<?php
/**
 * Admin Layout Template
 * Used by all admin pages
 */
$locale = app_locale();
$dir = dir_attr();
$lang = lang_attr();
$primaryColor = get_primary_color();
$secondaryColor = get_secondary_color();
$officeName = get_office_name();
$logo = get_logo();
$user = $data['user'] ?? ($GLOBALS['auth']->user() ?? null);
$csrfToken = $data['csrf_token'] ?? csrf_token();
$currentPage = basename($_SERVER['SCRIPT_NAME'], '.php');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" dir="<?= e($dir) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title><?= e($meta_title ?? 'لوحة التحكم') ?> - <?= e($officeName) ?></title>
    <meta name="description" content="<?= e($meta_description ?? 'لوحة تحكم مكتب العقارات') ?>">
    <meta name="robots" content="noindex, nofollow">

    <!-- Favicon -->
    <?php $favicon = setting('favicon', ''); ?>
    <link rel="icon" href="<?= $favicon ? upload_asset($favicon) : asset('images/favicon.ico') ?>">

    <!-- CSS Variables for Dynamic Colors -->
    <style>
        :root {
            --primary-color: <?= e($primaryColor) ?>;
            --secondary-color: <?= e($secondaryColor) ?>;
            --primary-light: <?= e(lighten_color($primaryColor, 10)) ?>;
            --secondary-light: <?= e(lighten_color($secondaryColor, 10)) ?>;
            --primary-dark: <?= e(darken_color($primaryColor, 10)) ?>;
            --secondary-dark: <?= e(darken_color($secondaryColor, 10)) ?>;
        }
    </style>

    <!-- Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=<?= date('YmdHis') ?>">

    <!-- RTL Support -->
    <?php if ($dir === 'rtl'): ?>
    <link rel="stylesheet" href="<?= asset('css/rtl.css') ?>?v=<?= date('YmdHis') ?>">
    <?php endif; ?>

    <meta name="csrf-token" content="<?= e($csrfToken) ?>">
</head>
<body class="admin-body">

    <!-- Admin Wrapper -->
    <div class="admin-wrapper">

        <!-- Sidebar -->
        <aside class="admin-sidebar" id="admin-sidebar" role="navigation" aria-label="<?= __('القائمة الرئيسية') ?>">
            <?php require TEMPLATES_PATH . '/admin/sidebar.php'; ?>
        </aside>

        <!-- Main Content Area -->
        <div class="admin-main" id="admin-main">

            <!-- Top Bar -->
            <header class="admin-topbar" role="banner">
                <?php require TEMPLATES_PATH . '/admin/header.php'; ?>
            </header>

            <!-- Page Content -->
            <main class="admin-content" role="main" id="admin-content">
                <div class="container-fluid">
                    <!-- Flash Messages -->
                    <?php if (has_flash('success')): ?>
                    <div class="alert alert-success alert-dismissible" role="alert" aria-live="polite">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span><?= flash('success') ?></span>
                        <button type="button" class="alert-close" aria-label="<?= __('إغلاق') ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="18" y1="6" x2="6" y2="18"/>
                                <line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                    </div>
                    <?php endif; ?>

                    <?php if (has_flash('error')): ?>
                    <div class="alert alert-error alert-dismissible" role="alert" aria-live="assertive">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                        <span><?= flash('error') ?></span>
                        <button type="button" class="alert-close" aria-label="<?= __('إغلاق') ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="18" y1="6" x2="6" y2="18"/>
                                <line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                    </div>
                    <?php endif; ?>

                    <?php if (has_flash('warning')): ?>
                    <div class="alert alert-warning alert-dismissible" role="alert" aria-live="polite">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                            <line x1="12" y1="9" x2="12" y2="13"/>
                            <line x1="12" y1="17" x2="12.01" y2="17"/>
                        </svg>
                        <span><?= flash('warning') ?></span>
                        <button type="button" class="alert-close" aria-label="<?= __('إغلاق') ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="18" y1="6" x2="6" y2="18"/>
                                <line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                    </div>
                    <?php endif; ?>

                    <!-- Page Header -->
                    <?php if (!empty($page_title) || !empty($page_subtitle)): ?>
                    <div class="page-header">
                        <div class="page-header-content">
                            <?php if (!empty($page_title)): ?>
                            <h1 class="page-title"><?= e($page_title) ?></h1>
                            <?php endif; ?>
                            <?php if (!empty($page_subtitle)): ?>
                            <p class="page-subtitle"><?= e($page_subtitle) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="page-header-actions">
                            <?= $page_actions ?? '' ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Content -->
                    <?= $content ?? '' ?>
                </div>
            </main>

            <!-- Footer -->
            <footer class="admin-footer" role="contentinfo">
                <div class="container-fluid">
                    <div class="footer-content">
                        <p class="footer-copyright">
                            &copy; <?= date('Y') ?> <?= e($officeName) ?>. <?= __('جميع الحقوق محفوظة') ?>
                        </p>
                        <p class="footer-version">
                            <?= __('إصدار') ?> 1.0.0
                        </p>
                    </div>
                </div>
            </footer>

        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true"></div>

    <!-- JavaScript -->
    <script>
        window.AdminConfig = {
            baseUrl: '<?= e(url('/')) ?>',
            locale: '<?= e($locale) ?>',
            dir: '<?= e($dir) ?>',
            csrfToken: '<?= e($csrfToken) ?>',
            primaryColor: '<?= e($primaryColor) ?>',
            secondaryColor: '<?= e($secondaryColor) ?>',
        };
    </script>
    <script src="<?= asset('js/admin.js') ?>?v=<?= date('YmdHis') ?>"></script>

    <?= $inline_scripts ?? '' ?>
</body>
</html>