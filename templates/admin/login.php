<?php
/**
 * Admin Login View
 */
$locale = app_locale();
$dir = dir_attr();
$officeName = get_office_name();
$logo = get_logo();
$primaryColor = get_primary_color();
$secondaryColor = get_secondary_color();
?>
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <img src="<?= e($logo) ?>" alt="<?= e($officeName) ?>" loading="lazy">
            </div>
            <h1 class="login-title"><?= __('تسجيل دخول الإدارة') ?></h1>
            <p class="login-subtitle"><?= __('أدخل بياناتك للوصول إلى لوحة التحكم') ?></p>
        </div>

        <?php if (has_flash('error')): ?>
        <div class="alert alert-error" role="alert" aria-live="assertive">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="15" y1="9" x2="9" y2="15"/>
                <line x1="9" y1="9" x2="15" y2="15"/>
            </svg>
            <span><?= flash('error') ?></span>
        </div>
        <?php endif; ?>

        <?php if (has_flash('success')): ?>
        <div class="alert alert-success" role="alert" aria-live="polite">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <span><?= flash('success') ?></span>
        </div>
        <?php endif; ?>

        <form action="<?= url('admin/login.php') ?>" method="POST" class="login-form" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="username"><?= __('اسم المستخدم') ?></label>
                <div class="input-wrapper">
                    <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <input type="text" name="username" id="username" class="form-input" autocomplete="username" required autofocus aria-describedby="username-help">
                </div>
                <span id="username-help" class="form-help"><?= __('اسم المستخدم الخاص بك') ?></span>
            </div>

            <div class="form-group">
                <label for="password"><?= __('كلمة المرور') ?></label>
                <div class="input-wrapper">
                    <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input type="password" name="password" id="password" class="form-input" autocomplete="current-password" required aria-describedby="password-help">
                    <button type="button" class="toggle-password" aria-label="<?= __('إظهار/إخفاء كلمة المرور') ?>">
                        <svg class="eye-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="eye-closed" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" hidden>
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19M1 1l22 22"/>
                        </svg>
                    </button>
                </div>
                <span id="password-help" class="form-help"><?= __('كلمة المرور الخاصة بك') ?></span>
            </div>

            <div class="form-row">
                <div class="form-group checkbox-group">
                    <input type="checkbox" name="remember" id="remember" class="form-checkbox">
                    <label for="remember"><?= __('تذكرني') ?></label>
                </div>
                <a href="#" class="forgot-password"><?= __('نسيت كلمة المرور؟') ?></a>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-full">
                <span class="btn-text"><?= __('دخول') ?></span>
                <span class="btn-loader" hidden>
                    <svg class="spinner" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" stroke-opacity="0.25"/>
                        <path d="M12 2a10 10 0 0 1 10 10" stroke-linecap="round"/>
                    </svg>
                </span>
            </button>
        </form>

        <div class="login-footer">
            <p><?= __('© ') . date('Y') . ' ' . e($officeName) . '. ' . __('جميع الحقوق محفوظة') ?></p>
            <a href="<?= url('/') ?>" class="back-to-site">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M19 12H5"/>
                    <path d="M12 19l-7-7 7-7"/>
                </svg>
                <span><?= __('العودة للموقع') ?></span>
            </a>
        </div>
    </div>

    <!-- Background decoration -->
    <div class="login-bg" aria-hidden="true">
        <div class="bg-shape shape-1"></div>
        <div class="bg-shape shape-2"></div>
        <div class="bg-shape shape-3"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    const toggleBtn = document.querySelector('.toggle-password');
    const passwordInput = document.querySelector('#password');
    const eyeOpen = toggleBtn?.querySelector('.eye-open');
    const eyeClosed = toggleBtn?.querySelector('.eye-closed');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function() {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeOpen?.toggleAttribute('hidden', isPassword);
            eyeClosed?.toggleAttribute('hidden', !isPassword);
            this.setAttribute('aria-label', isPassword ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
        });
    }

    // Form loading state
    const form = document.querySelector('.login-form');
    const submitBtn = form?.querySelector('button[type="submit"]');
    const btnText = submitBtn?.querySelector('.btn-text');
    const btnLoader = submitBtn?.querySelector('.btn-loader');

    if (form && submitBtn) {
        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            btnText?.setAttribute('hidden', '');
            btnLoader?.removeAttribute('hidden');
        });
    }

    // Auto-focus username field
    const usernameInput = document.querySelector('#username');
    if (usernameInput) {
        usernameInput.focus();
    }
});
</script>