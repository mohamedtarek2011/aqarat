<?php
/**
 * Admin Change Password View
 */
$locale = app_locale();
$dir = dir_attr();
$forced = $data['forced'] ?? false;
$csrfToken = $data['csrf_token'] ?? csrf_token();
?>
<div class="change-password-container">
    <div class="change-password-card">
        <div class="change-password-header">
            <div class="change-password-icon">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h1><?= __('تغيير كلمة المرور') ?></h1>
            <p><?= $forced ? __('يجب تغيير كلمة المرور الافتراضية عند أول دخول') : __('أدخل كلمة المرور الحالية والجديدة لتحديث بيانات الاعتماد') ?></p>
        </div>

        <?php if (has_flash('success')): ?>
        <div class="alert alert-success" role="alert" aria-live="polite">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <span><?= flash('success') ?></span>
        </div>
        <?php endif; ?>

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

        <form action="<?= url('admin/change-password.php') ?>" method="POST" class="change-password-form" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="current_password"><?= __('كلمة المرور الحالية') ?> <span class="required" aria-hidden="true">*</span></label>
                <div class="input-wrapper">
                    <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input type="password" name="current_password" id="current_password" class="form-input" autocomplete="current-password" required aria-describedby="current-password-help">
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
                <span id="current-password-help" class="form-help"><?= __('كلمة المرور التي تستخدمها حالياً') ?></span>
            </div>

            <div class="form-group">
                <label for="new_password"><?= __('كلمة المرور الجديدة') ?> <span class="required" aria-hidden="true">*</span></label>
                <div class="input-wrapper">
                    <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input type="password" name="new_password" id="new_password" class="form-input" autocomplete="new-password" required minlength="8" aria-describedby="new-password-help">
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
                <span id="new-password-help" class="form-help"><?= __('8 أحرف على الأقل، تحتوي على حرف كبير، حرف صغير، رقم، ورمز خاص') ?></span>
                <div class="password-strength" id="password-strength" aria-live="polite" hidden>
                    <div class="strength-bar">
                        <div class="strength-fill" style="width: 0%"></div>
                    </div>
                    <span class="strength-text"></span>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password"><?= __('تأكيد كلمة المرور الجديدة') ?> <span class="required" aria-hidden="true">*</span></label>
                <div class="input-wrapper">
                    <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-input" autocomplete="new-password" required aria-describedby="confirm-password-help">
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
                <span id="confirm-password-help" class="form-help"><?= __('أعد كتابة كلمة المرور الجديدة للتأكيد') ?></span>
            </div>

            <div class="form-actions">
                <a href="<?= url('admin/index.php') ?>" class="btn btn-outline">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>
                    </svg>
                    <span><?= __('إلغاء') ?></span>
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    <span><?= __('تحديث كلمة المرور') ?></span>
                </button>
            </div>
        </form>

        <?php if ($forced): ?>
        <div class="forced-notice">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <p><?= __('يجب تغيير كلمة المرور قبل الوصول للوحة التحكم') ?></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(btn => {
        const wrapper = btn.closest('.input-wrapper');
        const input = wrapper?.querySelector('input[type="password"]');
        const eyeOpen = btn.querySelector('.eye-open');
        const eyeClosed = btn.querySelector('.eye-closed');

        if (input && btn) {
            btn.addEventListener('click', function() {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                eyeOpen?.toggleAttribute('hidden', isPassword);
                eyeClosed?.toggleAttribute('hidden', !isPassword);
                this.setAttribute('aria-label', isPassword ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
            });
        }
    });

    // Password strength meter
    const newPasswordInput = document.getElementById('new_password');
    const strengthContainer = document.getElementById('password-strength');
    const strengthFill = strengthContainer?.querySelector('.strength-fill');
    const strengthText = strengthContainer?.querySelector('.strength-text');

    if (newPasswordInput && strengthContainer) {
        newPasswordInput.addEventListener('input', function() {
            const password = this.value;
            if (password.length === 0) {
                strengthContainer.hidden = true;
                return;
            }

            strengthContainer.hidden = false;

            // Calculate strength
            let score = 0;
            const checks = {
                length: password.length >= 8,
                lowercase: /[a-z]/.test(password),
                uppercase: /[A-Z]/.test(password),
                number: /\d/.test(password),
                special: /[@$!%*?&]/.test(password)
            };

            Object.values(checks).forEach(check => {
                if (check) score++;
            });

            // Update UI
            const percentages = [0, 20, 40, 60, 80, 100];
            const labels = [
                'ضعيفة جداً',
                'ضعيفة',
                'متوسطة',
                'جيدة',
                'قوية',
                'قوية جداً'
            ];
            const colors = [
                'var(--color-error)',
                'var(--color-error)',
                'var(--color-warning)',
                'var(--color-info)',
                'var(--color-success)',
                'var(--color-success)'
            ];

            const percent = percentages[score] || 0;
            strengthFill.style.width = `${percent}%`;
            strengthFill.style.backgroundColor = colors[score] || colors[0];
            strengthText.textContent = labels[score] || labels[0];
        });
    }

    // Form validation
    const form = document.querySelector('.change-password-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            let valid = true;
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');

            // Check password match
            if (newPassword && confirmPassword && newPassword.value !== confirmPassword.value) {
                confirmPassword.classList.add('error');
                showToast('<?= __('كلمتا المرور غير متطابقتين') ?>', 'error');
                valid = false;
            } else {
                confirmPassword?.classList.remove('error');
            }

            // Check password requirements
            if (newPassword && newPassword.value.length > 0) {
                const checks = {
                    length: newPassword.value.length >= 8,
                    lowercase: /[a-z]/.test(newPassword.value),
                    uppercase: /[A-Z]/.test(newPassword.value),
                    number: /\d/.test(newPassword.value),
                    special: /[@$!%*?&]/.test(newPassword.value)
                };

                if (!Object.values(checks).every(check => check)) {
                    newPassword.classList.add('error');
                    showToast('<?= __('كلمة المرور يجب أن تكون 8 أحرف على الأقل، وتحتوي على حرف كبير، حرف صغير، رقم، ورمز خاص') ?>', 'error');
                    valid = false;
                } else {
                    newPassword.classList.remove('error');
                }
            }

            if (!valid) {
                e.preventDefault();
            }
        });
    }

    // Toast function
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container') || createToastContainer();
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', type === 'error' ? 'assertive' : 'polite');
        toast.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                ${type === 'success' ? '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>' : '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>'}
            </svg>
            <span>${message}</span>
            <button class="toast-close" aria-label="<?= __('إغلاق') ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        `;
        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('toast-hiding');
            setTimeout(() => toast.remove(), 300);
        }, 5000);

        toast.querySelector('.toast-close')?.addEventListener('click', () => {
            toast.classList.add('toast-hiding');
            setTimeout(() => toast.remove(), 300);
        });
    }

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        container.setAttribute('role', 'region');
        container.setAttribute('aria-live', 'polite');
        container.setAttribute('aria-label', 'الإشعارات');
        document.body.appendChild(container);
        return container;
    }

    // Check for flash messages
    <?php if (has_flash('success')): ?>
    showToast('<?= e(flash('success')) ?>', 'success');
    <?php endif; ?>
    <?php if (has_flash('error')): ?>
    showToast('<?= e(flash('error')) ?>', 'error');
    <?php endif; ?>
});
</script>