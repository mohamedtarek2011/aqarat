<?php
/**
 * Admin Header Template
 * Used by admin layout
 */
$locale = app_locale();
$dir = dir_attr();
$officeName = get_office_name();
$logo = get_logo();
$user = $data['user'] ?? ($GLOBALS['auth']->user() ?? null);
$currentPage = basename($_SERVER['SCRIPT_NAME'], '.php');
?>
<div class="topbar-content">
    <!-- Sidebar Toggle (Mobile) -->
    <button class="sidebar-toggle" id="sidebar-toggle" aria-expanded="false" aria-controls="admin-sidebar" aria-label="<?= __('فتح القائمة') ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <line x1="3" y1="12" x2="21" y2="12"/>
            <line x1="3" y1="6" x2="21" y2="6"/>
            <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>

    <!-- Logo / Brand -->
    <a href="<?= url('admin/index.php') ?>" class="topbar-brand" aria-label="<?= e($officeName) ?>">
        <img src="<?= e($logo) ?>" alt="<?= e($officeName) ?>" class="topbar-logo" loading="lazy">
        <span class="topbar-title"><?= e($officeName) ?></span>
    </a>

    <!-- Search (optional) -->
    <div class="topbar-search" role="search" aria-label="<?= __('البحث في لوحة التحكم') ?>">
        <label for="topbar-search" class="visually-hidden"><?= __('البحث') ?></label>
        <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="11" cy="11" r="8"/>
            <path d="M21 21l-4.35-4.35"/>
        </svg>
        <input type="search" id="topbar-search" class="topbar-search-input" placeholder="<?= __('ابحث في العقارات، الإعدادات...') ?>" autocomplete="off">
        <div class="topbar-search-results" id="topbar-search-results" hidden></div>
    </div>

    <!-- Right Side Actions -->
    <div class="topbar-actions">

        <!-- View Site Link -->
        <a href="<?= url('/') ?>" class="topbar-btn" target="_blank" rel="noopener noreferrer" aria-label="<?= __('عرض الموقع') ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="2" y1="12" x2="22" y2="12"/>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
            </svg>
            <span class="topbar-btn-text"><?= __('الموقع') ?></span>
        </a>

        <!-- Notifications (if messages exist) -->
        <?php
        $unreadCount = (int)($GLOBALS['db']->fetchColumn("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0") ?? 0);
        if ($unreadCount > 0):
        ?>
        <div class="topbar-notifications" role="button" aria-haspopup="true" aria-expanded="false" aria-label="<?= sprintf(__('%d رسائل غير مقروءة'), $unreadCount) ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <span class="notification-badge" aria-label="<?= sprintf(__('%d رسائل غير مقروءة'), $unreadCount) ?>"><?= $unreadCount > 9 ? '9+' : $unreadCount ?></span>
            <div class="notification-dropdown" hidden>
                <div class="notification-header">
                    <h3><?= __('الرسائل') ?></h3>
                    <a href="<?= url('admin/messages.php') ?>" class="view-all"><?= __('عرض الكل') ?></a>
                </div>
                <?php
                $recentMessages = $GLOBALS['db']->fetchAll(
                    "SELECT id, name, subject, created_at FROM contact_messages WHERE is_read = 0 ORDER BY created_at DESC LIMIT 5"
                );
                ?>
                <?php if (!empty($recentMessages)): ?>
                <ul class="notification-list">
                    <?php foreach ($recentMessages as $msg): ?>
                    <li>
                        <a href="<?= url('admin/messages.php') ?>">
                            <div class="notification-item">
                                <div class="notification-icon unread">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                        <polyline points="22,6 12,13 2,6"/>
                                    </svg>
                                </div>
                                <div class="notification-content">
                                    <p class="notification-title"><?= e($msg['name']) ?></p>
                                    <p class="notification-text"><?= e(truncate($msg['subject'] ?? '', 50)) ?></p>
                                    <time class="notification-time" datetime="<?= e($msg['created_at']) ?>"><?= time_ago($msg['created_at']) ?></time>
                                </div>
                            </div>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                <div class="notification-empty"><?= __('لا توجد رسائل جديدة') ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Language Switcher -->
        <div class="topbar-lang" role="group" aria-label="<?= __('اللغة') ?>">
            <a href="<?= url('admin/?lang=ar') ?>" class="topbar-lang-btn <?= $locale === 'ar' ? 'active' : '' ?>" aria-current="<?= $locale === 'ar' ? 'true' : 'false' ?>">
                <span>🇪🇬</span>
            </a>
            <a href="<?= url('admin/?lang=en') ?>" class="topbar-lang-btn <?= $locale === 'en' ? 'active' : '' ?>" aria-current="<?= $locale === 'en' ? 'true' : 'false' ?>">
                <span>🇺🇸</span>
            </a>
        </div>

        <!-- User Menu -->
        <div class="topbar-user" role="button" aria-haspopup="true" aria-expanded="false" aria-label="<?= sprintf(__('قائمة المستخدم: %s'), $user['username'] ?? '') ?>">
            <div class="user-avatar">
                <?php if (!empty($user['avatar'])): ?>
                <img src="<?= upload_asset($user['avatar']) ?>" alt="" loading="lazy">
                <?php else: ?>
                <span><?= mb_strtoupper(mb_substr($user['username'] ?? 'A', 0, 1)) ?></span>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <span class="user-name"><?= e($user['username'] ?? 'Admin') ?></span>
                <span class="user-role"><?= e($user['role'] === 'admin' ? __('مدير') : __('محرر')) ?></span>
            </div>
            <svg class="user-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <polyline points="6 9 12 15 18 9"/>
            </svg>
            <div class="user-dropdown" hidden>
                <div class="user-dropdown-header">
                    <div class="user-avatar-large">
                        <?php if (!empty($user['avatar'])): ?>
                        <img src="<?= upload_asset($user['avatar']) ?>" alt="">
                        <?php else: ?>
                        <span><?= mb_strtoupper(mb_substr($user['username'] ?? 'A', 0, 1)) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="user-dropdown-info">
                        <h4><?= e($user['username'] ?? 'Admin') ?></h4>
                        <span class="user-role-badge"><?= e($user['role'] === 'admin' ? __('مدير النظام') : __('محرر')) ?></span>
                    </div>
                </div>
                <div class="user-dropdown-divider"></div>
                <a href="<?= url('admin/change-password.php') ?>" class="dropdown-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <span><?= __('تغيير كلمة المرور') ?></span>
                </a>
                <a href="<?= url('admin/settings.php') ?>" class="dropdown-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 21.9a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.69 9 1.65 1.65 0 0 0 3 10.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    <span><?= __('الإعدادات') ?></span>
                </a>
                <div class="user-dropdown-divider"></div>
                <form action="<?= url('admin/logout.php') ?>" method="POST" style="display: inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="dropdown-item dropdown-danger">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span><?= __('تسجيل الخروج') ?></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>