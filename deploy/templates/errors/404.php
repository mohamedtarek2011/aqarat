<?php
/**
 * 404 Error Page Template
 */
$locale = app_locale();
$dir = dir_attr();
$officeName = get_office_name();
$logo = get_logo();
?>
<div class="error-page" role="main">
    <div class="container">
        <div class="error-content">
            <div class="error-illustration" aria-hidden="true">
                <svg width="200" height="200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>

            <h1 class="error-code">404</h1>
            <h2 class="error-title"><?= __('الصفحة غير موجودة') ?></h2>
            <p class="error-message"><?= __('عذراً، الصفحة التي تبحث عنها غير موجودة أو تم نقلها.') ?></p>

            <div class="error-actions">
                <a href="<?= url('/') ?>" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span><?= __('العودة للرئيسية') ?></span>
                </a>
                <a href="<?= url('properties.php') ?>" class="btn btn-outline">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span><?= __('تصفح العقارات') ?></span>
                </a>
            </div>

            <div class="error-suggestions">
                <p><?= __('قد تفيدك هذه الروابط:') ?></p>
                <nav aria-label="<?= __('روابط مقترحة') ?>">
                    <ul>
                        <li><a href="<?= url('properties.php') ?>"><?= __('جميع العقارات') ?></a></li>
                        <li><a href="<?= url('properties.php?type=شقة') ?>"><?= __('شقق للبيع') ?></a></li>
                        <li><a href="<?= url('properties.php?type=فيلا') ?>"><?= __('فيلات للبيع') ?></a></li>
                        <li><a href="<?= url('contact.php') ?>"><?= __('اتصل بنا') ?></a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>