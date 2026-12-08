<?php
/**
 * Admin Sidebar Template
 * Used by admin layout
 */
$locale = app_locale();
$dir = dir_attr();
$currentPage = basename($_SERVER['SCRIPT_NAME'], '.php');
?>
<div class="sidebar-header">
    <div class="sidebar-brand">
        <img src="<?= e(get_logo()) ?>" alt="<?= e(get_office_name()) ?>" class="sidebar-logo" loading="lazy">
        <span class="sidebar-title"><?= e(get_office_name()) ?></span>
    </div>
    <span class="sidebar-badge"><?= __('لوحة التحكم') ?></span>
</div>

<nav class="sidebar-nav" role="navigation" aria-label="<?= __('التنقل الرئيسي') ?>">
    <ul class="nav-list" role="list">

        <!-- Dashboard -->
        <li class="nav-item">
            <a href="<?= url('admin/index.php') ?>"
               class="nav-link <?= $currentPage === 'index' ? 'active' : '' ?>"
               role="menuitem"
               aria-current="<?= $currentPage === 'index' ? 'page' : 'false' ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                <span class="nav-text"><?= __('لوحة التحكم') ?></span>
            </a>
        </li>

        <!-- Properties Section -->
        <li class="nav-section">
            <span class="nav-section-title"><?= __('العقارات') ?></span>
        </li>

        <li class="nav-item">
            <a href="<?= url('admin/properties.php') ?>"
               class="nav-link <?= in_array($currentPage, ['properties']) ? 'active' : '' ?>"
               role="menuitem"
               aria-current="<?= in_array($currentPage, ['properties']) ? 'page' : 'false' ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span class="nav-text"><?= __('جميع العقارات') ?></span>
                <?php
                $totalProps = (int)($GLOBALS['db']->fetchColumn("SELECT COUNT(*) FROM properties") ?? 0);
                if ($totalProps > 0):
                ?>
                <span class="nav-badge"><?= $totalProps ?></span>
                <?php endif; ?>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('admin/property-form.php') ?>"
               class="nav-link <?= $currentPage === 'property-form' ? 'active' : '' ?>"
               role="menuitem"
               aria-current="<?= $currentPage === 'property-form' ? 'page' : 'false' ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span class="nav-text"><?= __('إضافة عقار جديد') ?></span>
            </a>
        </li>

        <!-- Featured Properties Quick Link -->
        <li class="nav-item">
            <a href="<?= url('admin/properties.php?featured=1') ?>"
               class="nav-link"
               role="menuitem">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                </svg>
                <span class="nav-text"><?= __('العقارات المميزة') ?></span>
                <?php
                $featuredCount = (int)($GLOBALS['db']->fetchColumn("SELECT COUNT(*) FROM properties WHERE featured = 1 AND status = 'active'") ?? 0);
                if ($featuredCount > 0):
                ?>
                <span class="nav-badge"><?= $featuredCount ?></span>
                <?php endif; ?>
            </a>
        </li>

        <!-- Messages Section -->
        <li class="nav-section">
            <span class="nav-section-title"><?= __('التواصل') ?></span>
        </li>

        <li class="nav-item">
            <a href="<?= url('admin/messages.php') ?>"
               class="nav-link <?= $currentPage === 'messages' ? 'active' : '' ?>"
               role="menuitem"
               aria-current="<?= $currentPage === 'messages' ? 'page' : 'false' ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <span class="nav-text"><?= __('رسائل الزوار') ?></span>
                <?php
                $unreadMessages = (int)($GLOBALS['db']->fetchColumn("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0") ?? 0);
                if ($unreadMessages > 0):
                ?>
                <span class="nav-badge nav-badge-danger"><?= $unreadMessages > 99 ? '99+' : $unreadMessages ?></span>
                <?php endif; ?>
            </a>
        </li>

        <!-- Settings Section -->
        <li class="nav-section">
            <span class="nav-section-title"><?= __('الإعدادات') ?></span>
        </li>

        <li class="nav-item">
            <a href="<?= url('admin/settings.php') ?>"
               class="nav-link <?= $currentPage === 'settings' ? 'active' : '' ?>"
               role="menuitem"
               aria-current="<?= $currentPage === 'settings' ? 'page' : 'false' ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 21.9a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.69 9 1.65 1.65 0 0 0 3 10.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
                <span class="nav-text"><?= __('إعدادات الموقع') ?></span>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url('admin/change-password.php') ?>"
               class="nav-link <?= $currentPage === 'change-password' ? 'active' : '' ?>"
               role="menuitem"
               aria-current="<?= $currentPage === 'change-password' ? 'page' : 'false' ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <span class="nav-text"><?= __('تغيير كلمة المرور') ?></span>
            </a>
        </li>

        <!-- Users Management (Admin only) -->
        <?php if (($user['role'] ?? '') === 'admin'): ?>
        <li class="nav-item">
            <a href="<?= url('admin/users.php') ?>"
               class="nav-link <?= $currentPage === 'users' ? 'active' : '' ?>"
               role="menuitem"
               aria-current="<?= $currentPage === 'users' ? 'page' : 'false' ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span class="nav-text"><?= __('إدارة المستخدمين') ?></span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Logs/Activity (Admin only) -->
        <?php if (($user['role'] ?? '') === 'admin'): ?>
        <li class="nav-item">
            <a href="<?= url('admin/logs.php') ?>"
               class="nav-link <?= $currentPage === 'logs' ? 'active' : '' ?>"
               role="menuitem"
               aria-current="<?= $currentPage === 'logs' ? 'page' : 'false' ?>">
                <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span class="nav-text"><?= __('سجل النشاط') ?></span>
            </a>
        </li>
        <?php endif; ?>

    </ul>
</div>

<!-- Sidebar Footer -->
<div class="sidebar-footer">
    <div class="sidebar-user">
        <div class="user-avatar-small">
            <?php if (!empty($user['avatar'])): ?>
            <img src="<?= upload_asset($user['avatar']) ?>" alt="" loading="lazy">
            <?php else: ?>
            <span><?= mb_strtoupper(mb_substr($user['username'] ?? 'A', 0, 1)) ?></span>
            <?php endif; ?>
        </div>
        <div class="user-info-small">
            <span class="user-name-small"><?= e($user['username'] ?? 'Admin') ?></span>
            <span class="user-role-small"><?= e($user['role'] === 'admin' ? __('مدير') : __('محرر')) ?></span>
        </div>
    </div>
    <a href="<?= url('admin/logout.php') ?>" class="sidebar-logout" aria-label="<?= __('تسجيل الخروج') ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        <span><?= __('خروج') ?></span>
    </a>
</div>