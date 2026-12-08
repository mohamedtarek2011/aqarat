<?php
/**
 * Header Template
 * Used by main layout
 */
$locale = app_locale();
$dir = dir_attr();
$officeName = get_office_name();
$logo = get_logo();
$whatsappNumber = setting('whatsapp_number', '01000000000');
$isHome = (basename($_SERVER['SCRIPT_NAME']) === 'index.php' || $_SERVER['REQUEST_URI'] === '/' || $_SERVER['REQUEST_URI'] === '/index.php');
?>
<div class="header-top" role="banner">
    <div class="container">
        <div class="header-top-content">
            <div class="header-contact">
                <?php $phone = setting('office_phone', ''); ?>
                <?php if ($phone): ?>
                <a href="tel:<?= e($phone) ?>" class="contact-item" aria-label="<?= __('هاتف المكتب') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    <span><?= e($phone) ?></span>
                </a>
                <?php endif; ?>

                <?php $email = setting('office_email', ''); ?>
                <?php if ($email): ?>
                <a href="mailto:<?= e($email) ?>" class="contact-item" aria-label="<?= __('بريد المكتب الإلكتروني') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    <span><?= e($email) ?></span>
                </a>
                <?php endif; ?>
            </div>

            <div class="header-actions">
                <!-- Language Switcher -->
                <div class="lang-switcher" role="group" aria-label="<?= __('اختيار اللغة') ?>">
                    <a href="<?= url('/?lang=ar') . (parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY) ? '&' . preg_replace('/(^|&)lang=[^&]*/', '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY)) : '') ?>"
                       class="lang-btn <?= $locale === 'ar' ? 'active' : '' ?>"
                       aria-current="<?= $locale === 'ar' ? 'true' : 'false' ?>"
                       aria-label="<?= __('العربية') ?>">
                        <span class="lang-flag">🇪🇬</span>
                        <span class="lang-code">AR</span>
                    </a>
                    <a href="<?= url('/?lang=en') . (parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY) ? '&' . preg_replace('/(^|&)lang=[^&]*/', '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY)) : '') ?>"
                       class="lang-btn <?= $locale === 'en' ? 'active' : '' ?>"
                       aria-current="<?= $locale === 'en' ? 'true' : 'false' ?>"
                       aria-label="<?= __('English') ?>">
                        <span class="lang-flag">🇺🇸</span>
                        <span class="lang-code">EN</span>
                    </a>
                </div>

                <!-- WhatsApp Quick Link -->
                <a href="<?= whatsapp_url() ?>" class="header-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="<?= __('تواصل عبر واتساب') ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M17.472 14.382C17.232 13.974 16.368 13.878 15.912 14.022C15.192 14.238 14.352 14.91 13.512 16.326C12.672 17.742 10.752 18.126 9.108 17.106C7.464 16.086 6.54 14.382 6.54 12.33C6.54 10.842 7.056 9.534 7.896 8.49C8.736 7.446 10.008 6.582 11.592 6.222C12.312 6.054 13.248 6.03 13.824 6.03C14.244 6.03 14.688 6.066 15.084 6.114C15.684 6.162 16.296 6.258 16.83 6.45C17.364 6.642 17.772 6.942 18.048 7.326C18.324 7.71 18.402 8.13 18.306 8.538C18.21 8.958 18.006 9.366 17.73 9.762C17.394 10.23 16.992 10.674 16.62 11.13C15.42 12.426 14.634 13.506 14.634 13.506C14.562 13.758 14.622 13.998 14.85 14.13C15.078 14.25 15.384 14.322 15.702 14.34C16.056 14.358 16.512 14.334 16.92 14.274C17.172 14.244 17.652 14.13 17.838 13.974C18.024 13.818 18.102 13.578 17.958 13.434C17.79 13.278 17.574 13.2 17.472 13.092L17.472 14.382ZM12 2C6.486 2 2 6.486 2 12C2 14.202 3.174 16.2 5.1 17.568L3.282 21.882L7.608 20.07C8.94 21.978 10.896 23.16 12.996 23.16C18.51 23.16 23.16 18.51 23.16 12C23.16 6.486 18.51 2 12 2Z" fill="currentColor"/>
                    </svg>
                    <span><?= __('واتساب') ?></span>
                </a>

                <!-- Compare Badge -->
                <a href="<?= url('compare.php') ?>" class="header-compare" aria-label="<?= __('مقارنة العقارات') ?>" style="position: relative;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M7 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4M7 7v3m10 0v-3m-10 10h10"/>
                    </svg>
                    <span class="compare-badge" id="header-compare-badge" style="position: absolute; top: -8px; right: -8px; background: var(--primary-color); color: #fff; font-size: 0.7rem; font-weight: 700; padding: 2px 6px; border-radius: 10px; min-width: 20px; text-align: center; display: none;">0</span>
                </a>

                <!-- Admin Link (if logged in) -->
                <?php if (is_admin()): ?>
                <a href="<?= url('admin/index.php') ?>" class="header-admin-link" aria-label="<?= __('لوحة التحكم') ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                        <path d="M8 21h8"/>
                        <path d="M12 17v4"/>
                    </svg>
                    <span><?= __('الإدارة') ?></span>
                </a>
                <?php else: ?>
                <a href="<?= url('admin/login.php') ?>" class="header-login" aria-label="<?= __('تسجيل الدخول') ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    <span><?= __('دخول') ?></span>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<nav class="main-nav" role="navigation" aria-label="<?= __('التنقل الرئيسي') ?>">
    <div class="container">
        <div class="nav-content">
            <!-- Logo -->
            <a href="<?= url('/') ?>" class="site-logo" aria-label="<?= e($officeName) ?> - <?= __('الرئيسية') ?>">
                <img src="<?= e($logo) ?>" alt="<?= e($officeName) ?>" class="logo-img" loading="lazy">
                <span class="logo-text"><?= e($officeName) ?></span>
            </a>

            <!-- Desktop Navigation -->
            <ul class="nav-menu" role="menubar">
                <li role="none">
                    <a href="<?= url('/') ?>" class="nav-link <?= $isHome ? 'active' : '' ?>" role="menuitem" aria-current="<?= $isHome ? 'page' : 'false' ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span><?= __('الرئيسية') ?></span>
                    </a>
                </li>
                <li role="none">
                    <a href="<?= url('properties.php') ?>" class="nav-link" role="menuitem">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span><?= __('العقارات') ?></span>
                    </a>
                </li>
                <li role="none">
                    <a href="<?= url('#about') ?>" class="nav-link" role="menuitem">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 16v-4"/>
                            <path d="M12 8h.01"/>
                        </svg>
                        <span><?= __('من نحن') ?></span>
                    </a>
                </li>
                <li role="none">
                    <a href="<?= url('contact.php') ?>" class="nav-link" role="menuitem">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span><?= __('اتصل بنا') ?></span>
                    </a>
                </li>
            </ul>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="<?= __('فتح القائمة') ?>">
                <span class="hamburger" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobile-menu" role="navigation" aria-label="<?= __('قائمة الجوال') ?>" hidden>
            <ul class="mobile-nav-menu">
                <li>
                    <a href="<?= url('/') ?>" class="mobile-nav-link <?= $isHome ? 'active' : '' ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span><?= __('الرئيسية') ?></span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('properties.php') ?>" class="mobile-nav-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span><?= __('العقارات') ?></span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('#about') ?>" class="mobile-nav-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 16v-4"/>
                            <path d="M12 8h.01"/>
                        </svg>
                        <span><?= __('من نحن') ?></span>
                    </a>
                </li>
                <li>
                    <a href="<?= url('contact.php') ?>" class="mobile-nav-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span><?= __('اتصل بنا') ?></span>
                    </a>
                </li>
                <li class="mobile-nav-divider"></li>
                <li>
                    <div class="mobile-lang-switcher">
                        <a href="<?= url('/?lang=ar') ?>" class="mobile-lang-btn <?= $locale === 'ar' ? 'active' : '' ?>">
                            <span>🇪🇬</span> العربية
                        </a>
                        <a href="<?= url('/?lang=en') ?>" class="mobile-lang-btn <?= $locale === 'en' ? 'active' : '' ?>">
                            <span>🇺🇸</span> English
                        </a>
                    </div>
                </li>
                <li>
                    <a href="<?= whatsapp_url() ?>" class="mobile-whatsapp-btn" target="_blank" rel="noopener noreferrer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M17.472 14.382C17.232 13.974 16.368 13.878 15.912 14.022C15.192 14.238 14.352 14.91 13.512 16.326C12.672 17.742 10.752 18.126 9.108 17.106C7.464 16.086 6.54 14.382 6.54 12.33C6.54 10.842 7.056 9.534 7.896 8.49C8.736 7.446 10.008 6.582 11.592 6.222C12.312 6.054 13.248 6.03 13.824 6.03C14.244 6.03 14.688 6.066 15.084 6.114C15.684 6.162 16.296 6.258 16.83 6.45C17.364 6.642 17.772 6.942 18.048 7.326C18.324 7.71 18.402 8.13 18.306 8.538C18.21 8.958 18.006 9.366 17.73 9.762C17.394 10.23 16.992 10.674 16.62 11.13C15.42 12.426 14.634 13.506 14.634 13.506C14.562 13.758 14.622 13.998 14.85 14.13C15.078 14.25 15.384 14.322 15.702 14.34C16.056 14.358 16.512 14.334 16.92 14.274C17.172 14.244 17.652 14.13 17.838 13.974C18.024 13.818 18.102 13.578 17.958 13.434C17.79 13.278 17.574 13.2 17.472 13.092L17.472 14.382ZM12 2C6.486 2 2 6.486 2 12C2 14.202 3.174 16.2 5.1 17.568L3.282 21.882L7.608 20.07C8.94 21.978 10.896 23.16 12.996 23.16C18.51 23.16 23.16 18.51 23.16 12C23.16 6.486 18.51 2 12 2Z" fill="currentColor"/>
                        </svg>
                        <span><?= __('تواصل عبر واتساب') ?></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Search Bar (on properties page) -->
<?php if (basename($_SERVER['SCRIPT_NAME']) === 'properties.php'): ?>
<div class="search-bar-container">
    <div class="container">
        <form action="<?= url('properties.php') ?>" method="GET" class="search-form" role="search" aria-label="<?= __('البحث في العقارات') ?>">
            <div class="search-input-group">
                <label for="search" class="visually-hidden"><?= __('بحث') ?></label>
                <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="search" name="search" id="search" class="search-input" placeholder="<?= __('ابحث عن شقة، فيلا، أرض، محل، أو شاليه...') ?>" value="<?= e($_GET['search'] ?? '') ?>" autocomplete="off" aria-describedby="search-hint">
            </div>
            <button type="submit" class="search-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <span><?= __('بحث') ?></span>
            </button>
        </form>
    </div>
</div>
<?php endif; ?>