<?php
/**
 * Main Layout Template
 * Used by all public pages
 */
$locale = app_locale();
$dir = dir_attr();
$lang = lang_attr();
$primaryColor = get_primary_color();
$secondaryColor = get_secondary_color();
$officeName = get_office_name();
$logo = get_logo();
$whatsappNumber = setting('whatsapp_number', '01000000000');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" dir="<?= e($dir) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- SEO -->
    <title><?= e($meta_title ?? $officeName) ?></title>
    <meta name="description" content="<?= e($meta_description ?? '') ?>">
    <?php if (!empty($meta_keywords)): ?>
    <meta name="keywords" content="<?= e($meta_keywords) ?>">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:title" content="<?= e($meta_title ?? $officeName) ?>">
    <meta property="og:description" content="<?= e($meta_description ?? '') ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e(url($_SERVER['REQUEST_URI'])) ?>">
    <?php if (!empty($og_image)): ?>
    <meta property="og:image" content="<?= e($og_image) ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($meta_title ?? $officeName) ?>">
    <meta name="twitter:description" content="<?= e($meta_description ?? '') ?>">

    <!-- Favicon -->
    <?php $favicon = setting('favicon', ''); ?>
    <link rel="icon" href="<?= $favicon ? upload_asset($favicon) : asset('images/favicon.ico') ?>">
    <link rel="apple-touch-icon" href="<?= $favicon ? upload_asset($favicon) : asset('images/apple-touch-icon.png') ?>">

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
    <link rel="stylesheet" href="<?= asset('css/styles.css') ?>?v=1">

    <?= $csrf?->metaTag() ?? '' ?>
</head>
<body class="<?= $body_class ?? '' ?>">

    <!-- Skip Link for Accessibility -->
    <a href="#main-content" class="skip-link"><?= __('تخطي إلى المحتوى الرئيسي') ?></a>

    <!-- Header -->
    <header class="site-header" id="site-header">
        <?php require TEMPLATES_PATH . '/header.php'; ?>
    </header>

    <!-- Main Content -->
    <main id="main-content" class="site-main" role="main">
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="site-footer" id="site-footer" role="contentinfo">
        <?php require TEMPLATES_PATH . '/footer.php'; ?>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="<?= whatsapp_url() ?>" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="<?= __('تواصل عبر واتساب') ?>">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M17.472 14.382C17.232 13.974 16.368 13.878 15.912 14.022C15.192 14.238 14.352 14.91 13.512 16.326C12.672 17.742 10.752 18.126 9.108 17.106C7.464 16.086 6.54 14.382 6.54 12.33C6.54 10.842 7.056 9.534 7.896 8.49C8.736 7.446 10.008 6.582 11.592 6.222C12.312 6.054 13.248 6.03 13.824 6.03C14.244 6.03 14.688 6.066 15.084 6.114C15.684 6.162 16.296 6.258 16.83 6.45C17.364 6.642 17.772 6.942 18.048 7.326C18.324 7.71 18.402 8.13 18.306 8.538C18.21 8.958 18.006 9.366 17.73 9.762C17.394 10.23 16.992 10.674 16.62 11.13C15.42 12.426 14.634 13.506 14.634 13.506C14.562 13.758 14.622 13.998 14.85 14.13C15.078 14.25 15.384 14.322 15.702 14.34C16.056 14.358 16.512 14.334 16.92 14.274C17.172 14.244 17.652 14.13 17.838 13.974C18.024 13.818 18.102 13.578 17.958 13.434C17.79 13.278 17.574 13.2 17.472 13.092L17.472 14.382ZM12 2C6.486 2 2 6.486 2 12C2 14.202 3.174 16.2 5.1 17.568L3.282 21.882L7.608 20.07C8.94 21.978 10.896 23.16 12.996 23.16C18.51 23.16 23.16 18.51 23.16 12C23.16 6.486 18.51 2 12 2Z" fill="currentColor"/>
        </svg>
        <span class="whatsapp-tooltip"><?= __('واتساب') ?></span>
    </a>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="back-to-top" aria-label="<?= __('العودة للأعلى') ?>" hidden>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M18 15l-6-6-6 6"/>
        </svg>
    </button>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container" role="region" aria-live="polite" aria-label="<?= __('الإشعارات') ?>"></div>

    <!-- JavaScript -->
    <script>
        // Global config
        window.AqaratConfig = {
            baseUrl: '<?= e(url('/')) ?>',
            locale: '<?= e($locale) ?>',
            dir: '<?= e($dir) ?>',
            csrfToken: '<?= e(csrf_token()) ?>',
            whatsappNumber: '<?= e($whatsappNumber) ?>',
            currencySymbol: '<?= e(setting('currency_symbol', 'ج.م')) ?>',
        };
    </script>
    <script src="<?= asset('js/app.js') ?>?v=<?= date('YmdHis') ?>"></script>

    <?= $inline_scripts ?? '' ?>
</body>
</html>