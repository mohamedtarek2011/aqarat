<?php
/**
 * Admin Settings View
 */
$locale = app_locale();
$dir = dir_attr();
$settings = $data['settings'] ?? [];
$csrfToken = $data['csrf_token'] ?? csrf_token();
?>
<form action="<?= url('admin/settings.php') ?>" method="POST" class="admin-form settings-form" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>

    <!-- Tabs Navigation -->
    <div class="settings-tabs" role="tablist" aria-label="<?= __('إعدادات الموقع') ?>">
        <button type="button" class="tab-btn active" role="tab" aria-selected="true" aria-controls="tab-general" id="tab-btn-general"><?= __('عام') ?></button>
        <button type="button" class="tab-btn" role="tab" aria-selected="false" aria-controls="tab-appearance" id="tab-btn-appearance"><?= __('المظهر') ?></button>
        <button type="button" class="tab-btn" role="tab" aria-selected="false" aria-controls="tab-localization" id="tab-btn-localization"><?= __('التعريب') ?></button>
        <button type="button" class="tab-btn" role="tab" aria-selected="false" aria-controls="tab-seo" id="tab-btn-seo"><?= __('SEO') ?></button>
        <button type="button" class="tab-btn" role="tab" aria-selected="false" aria-controls="tab-properties" id="tab-btn-properties"><?= __('العقارات') ?></button>
    </div>

    <!-- Tab Panels -->
    <div class="tab-panels">

        <!-- General Tab -->
        <div class="tab-panel active" id="tab-general" role="tabpanel" aria-labelledby="tab-btn-general">
            <section class="form-section" aria-labelledby="general-title">
                <h2 id="general-title" class="section-title"><?= __('الإعدادات العامة') ?></h2>

                <div class="form-group">
                    <label for="office_name"><?= __('اسم المكتب') ?> <span class="required" aria-hidden="true">*</span></label>
                    <input type="text" name="office_name" id="office_name" class="form-input" value="<?= e($settings['general']['office_name']['value'] ?? '') ?>" required maxlength="100" aria-describedby="office-name-help">
                    <span id="office-name-help" class="form-help"><?= __('اسم المكتب كما يظهر في الموقع') ?></span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="office_phone"><?= __('هاتف المكتب') ?></label>
                        <input type="tel" name="office_phone" id="office_phone" class="form-input" value="<?= e($settings['general']['office_phone']['value'] ?? '') ?>" maxlength="20" autocomplete="tel" aria-describedby="office-phone-help">
                        <span id="office-phone-help" class="form-help"><?= __('رقم الهاتف للتواصل') ?></span>
                    </div>

                    <div class="form-group">
                        <label for="office_email"><?= __('بريد المكتب الإلكتروني') ?></label>
                        <input type="email" name="office_email" id="office_email" class="form-input" value="<?= e($settings['general']['office_email']['value'] ?? '') ?>" maxlength="150" autocomplete="email" aria-describedby="office-email-help">
                        <span id="office-email-help" class="form-help"><?= __('البريد الإلكتروني الرسمي') ?></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="office_address"><?= __('عنوان المكتب') ?></label>
                    <textarea name="office_address" id="office_address" class="form-textarea" rows="3" maxlength="500" aria-describedby="office-address-help"><?= e($settings['general']['office_address']['value'] ?? '') ?></textarea>
                    <span id="office-address-help" class="form-help"><?= __('العنوان الكامل للمكتب') ?></span>
                </div>

                <div class="form-group">
                    <label for="whatsapp_number"><?= __('رقم الواتساب') ?> <span class="required" aria-hidden="true">*</span></label>
                    <div class="input-wrapper">
                        <span class="input-prefix">+</span>
                        <input type="tel" name="whatsapp_number" id="whatsapp_number" class="form-input" value="<?= e($settings['general']['whatsapp_number']['value'] ?? '') ?>" required maxlength="20" autocomplete="tel" aria-describedby="whatsapp-help">
                    </div>
                    <span id="whatsapp-help" class="form-help"><?= __('رقم الواتساب للتواصل السريع (مع كود الدولة، مثال: 201000000000)') ?></span>
                </div>
            </section>
        </div>

        <!-- Appearance Tab -->
        <div class="tab-panel" id="tab-appearance" role="tabpanel" aria-labelledby="tab-btn-appearance" hidden>
            <section class="form-section" aria-labelledby="appearance-title">
                <h2 id="appearance-title" class="section-title"><?= __('إعدادات المظهر') ?></h2>

                <div class="form-row">
                    <div class="form-group">
                        <label for="primary_color"><?= __('اللون الأساسي') ?> <span class="required" aria-hidden="true">*</span></label>
                        <div class="color-input-wrapper">
                            <input type="color" name="primary_color" id="primary_color" class="form-color-input" value="<?= e($settings['appearance']['primary_color']['value'] ?? '#000000') ?>" required aria-describedby="primary-color-help">
                            <input type="text" name="primary_color_hex" id="primary_color_hex" class="form-input color-hex-input" value="<?= e($settings['appearance']['primary_color']['value'] ?? '#000000') ?>" maxlength="7" pattern="#[0-9a-fA-F]{6}" aria-label="<?= __('كود اللون الهيكس') ?>">
                        </div>
                        <span id="primary-color-help" class="form-help"><?= __('اللون الرئيسي للموقع (الأسود افتراضياً)') ?></span>
                    </div>

                    <div class="form-group">
                        <label for="secondary_color"><?= __('اللون الثانوي') ?> <span class="required" aria-hidden="true">*</span></label>
                        <div class="color-input-wrapper">
                            <input type="color" name="secondary_color" id="secondary_color" class="form-color-input" value="<?= e($settings['appearance']['secondary_color']['value'] ?? '#D4A843') ?>" required aria-describedby="secondary-color-help">
                            <input type="text" name="secondary_color_hex" id="secondary_color_hex" class="form-input color-hex-input" value="<?= e($settings['appearance']['secondary_color']['value'] ?? '#D4A843') ?>" maxlength="7" pattern="#[0-9a-fA-F]{6}" aria-label="<?= __('كود اللون الهيكس') ?>">
                        </div>
                        <span id="secondary-color-help" class="form-help"><?= __('اللون الثانوي للموقع (الذهبي افتراضياً)') ?></span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="logo"><?= __('الشعار') ?></label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="logo" id="logo" class="file-input" accept="image/jpeg,image/png,image/webp" data-max-size="2097152" aria-describedby="logo-help">
                            <div class="file-upload-info">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                <span><?= __('اختر ملف شعار') ?></span>
                            </div>
                        </div>
                        <span id="logo-help" class="form-help"><?= $settings['appearance']['logo_help']['value'] ?? 'الأبعاد المقترحة: 200x60 بكسل، تنسيقات: PNG, JPG, WebP، حد أقصى 2 ميجابايت' ?></span>
                        <?php if (!empty($settings['appearance']['logo']['value'])): ?>
                        <div class="current-file">
                            <img src="<?= upload_asset($settings['appearance']['logo']['value']) ?>" alt="<?= __('الشعار الحالي') ?>" class="current-logo-preview">
                            <span><?= __('الشعار الحالي') ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="favicon"><?= __('أيقونة المتصفح (Favicon)') ?></label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="favicon" id="favicon" class="file-input" accept="image/x-icon,image/png,image/webp" data-max-size="1048576" aria-describedby="favicon-help">
                            <div class="file-upload-info">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                <span><?= __('اختر ملف الأيقونة') ?></span>
                            </div>
                        </div>
                        <span id="favicon-help" class="form-help"><?= $settings['appearance']['favicon_help']['value'] ?? 'الأبعاد: 32x32 أو 16x16 بكسل، تنسيق: ICO أو PNG، حد أقصى 1 ميجابايت' ?></span>
                        <?php if (!empty($settings['appearance']['favicon']['value'])): ?>
                        <div class="current-file">
                            <img src="<?= upload_asset($settings['appearance']['favicon']['value']) ?>" alt="<?= __('الأيقونة الحالية') ?>" class="current-favicon-preview">
                            <span><?= __('الأيقونة الحالية') ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>

        <!-- Localization Tab -->
        <div class="tab-panel" id="tab-localization" role="tabpanel" aria-labelledby="tab-btn-localization" hidden>
            <section class="form-section" aria-labelledby="localization-title">
                <h2 id="localization-title" class="section-title"><?= __('إعدادات اللغة والعملة') ?></h2>

                <div class="form-row">
                    <div class="form-group">
                        <label for="currency"><?= __('كود العملة (ISO 4217)') ?> <span class="required" aria-hidden="true">*</span></label>
                        <input type="text" name="currency" id="currency" class="form-input" value="<?= e($settings['localization']['currency']['value'] ?? 'EGP') ?>" required maxlength="3" pattern="[A-Z]{3}" aria-describedby="currency-help">
                        <span id="currency-help" class="form-help"><?= __('كود العملة الدولي (EGP, USD, EUR, SAR...)') ?></span>
                    </div>

                    <div class="form-group">
                        <label for="currency_symbol"><?= __('رمز العملة') ?> <span class="required" aria-hidden="true">*</span></label>
                        <input type="text" name="currency_symbol" id="currency_symbol" class="form-input" value="<?= e($settings['localization']['currency_symbol']['value'] ?? 'ج.م') ?>" required maxlength="10" aria-describedby="currency-symbol-help">
                        <span id="currency-symbol-help" class="form-help"><?= __('الرمز المستخدم في عرض الأسعار (مثال: ج.م، $، €، ر.س)') ?></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="default_locale"><?= __('اللغة الافتراضية') ?> <span class="required" aria-hidden="true">*</span></label>
                    <select name="default_locale" id="default_locale" class="form-select" required>
                        <option value="ar" <?= ($settings['localization']['default_locale']['value'] ?? 'ar') === 'ar' ? 'selected' : '' ?>><?= __('العربية') ?></option>
                        <option value="en" <?= ($settings['localization']['default_locale']['value'] ?? 'ar') === 'en' ? 'selected' : '' ?>><?= __('English') ?></option>
                    </select>
                </div>
            </section>
        </div>

        <!-- SEO Tab -->
        <div class="tab-panel" id="tab-seo" role="tabpanel" aria-labelledby="tab-btn-seo" hidden>
            <section class="form-section" aria-labelledby="seo-title">
                <h2 id="seo-title" class="section-title"><?= __('إعدادات تحسين محركات البحث') ?></h2>

                <div class="form-group">
                    <label for="meta_title"><?= __('عنوان الموقع (Meta Title)') ?></label>
                    <input type="text" name="meta_title" id="meta_title" class="form-input" value="<?= e($settings['seo']['meta_title']['value'] ?? '') ?>" maxlength="60" aria-describedby="meta-title-help">
                    <span id="meta-title-help" class="form-help"><?= __('يظهر في تبويب المتصفح ونتائج البحث. الحد الأقصى 60 حرفاً.') ?></span>
                    <div class="char-count" data-max="60"><span id="meta-title-count">0</span>/60</div>
                </div>

                <div class="form-group">
                    <label for="meta_description"><?= __('وصف الموقع (Meta Description)') ?></label>
                    <textarea name="meta_description" id="meta_description" class="form-textarea" rows="4" maxlength="160" aria-describedby="meta-desc-help"><?= e($settings['seo']['meta_description']['value'] ?? '') ?></textarea>
                    <span id="meta-desc-help" class="form-help"><?= __('يظهر في نتائج البحث. الحد الأقصى 160 حرفاً.') ?></span>
                    <div class="char-count" data-max="160"><span id="meta-desc-count">0</span>/160</div>
                </div>

                <div class="form-group">
                    <label for="meta_keywords"><?= __('كلمات مفتاحية (Meta Keywords)') ?></label>
                    <input type="text" name="meta_keywords" id="meta_keywords" class="form-input" value="<?= e($settings['seo']['meta_keywords']['value'] ?? '') ?>" maxlength="255" aria-describedby="meta-keywords-help">
                    <span id="meta-keywords-help" class="form-help"><?= __('كلمات مفتاحية مفصولة بفواصل') ?></span>
                </div>
            </section>
        </div>

        <!-- Properties Options Tab -->
        <div class="tab-panel" id="tab-properties" role="tabpanel" aria-labelledby="tab-btn-properties" hidden>
            <section class="form-section" aria-labelledby="properties-options-title">
                <h2 id="properties-options-title" class="section-title"><?= __('خيارات العقارات (مفصولة بفواصل)') ?></h2>

                <div class="form-group">
                    <label for="property_types"><?= __('أنواع العقارات') ?> <span class="required" aria-hidden="true">*</span></label>
                    <textarea name="property_types" id="property_types" class="form-textarea" rows="2" required aria-describedby="property-types-help"><?= e($settings['properties']['property_types']['value'] ?? '') ?></textarea>
                    <span id="property-types-help" class="form-help"><?= __('أنواع العقارات المتاحة، مفصولة بفواصل. مثال: شقة، فيلا، أرض، محل، شاليه') ?></span>
                </div>

                <div class="form-group">
                    <label for="cities"><?= __('المدن') ?> <span class="required" aria-hidden="true">*</span></label>
                    <textarea name="cities" id="cities" class="form-textarea" rows="2" required aria-describedby="cities-help"><?= e($settings['properties']['cities']['value'] ?? '') ?></textarea>
                    <span id="cities-help" class="form-help"><?= __('المدن المتاحة، مفصولة بفواصل. مثال: القاهرة، الجيزة، الإسكندرية، الساحل الشمالي، العاصمة الإدارية') ?></span>
                </div>

                <div class="form-group">
                    <label for="transaction_types"><?= __('أنواع المعاملات') ?> <span class="required" aria-hidden="true">*</span></label>
                    <textarea name="transaction_types" id="transaction_types" class="form-textarea" rows="2" required aria-describedby="transaction-types-help"><?= e($settings['properties']['transaction_types']['value'] ?? '') ?></textarea>
                    <span id="transaction-types-help" class="form-help"><?= __('أنواع المعاملات، مفصولة بفواصل. مثال: بيع، إيجار') ?></span>
                </div>

                <div class="form-group">
                    <label for="finishing_types"><?= __('أنواع التشطيب') ?> <span class="required" aria-hidden="true">*</span></label>
                    <textarea name="finishing_types" id="finishing_types" class="form-textarea" rows="2" required aria-describedby="finishing-types-help"><?= e($settings['properties']['finishing_types']['value'] ?? '') ?></textarea>
                    <span id="finishing-types-help" class="form-help"><?= __('أنواع التشطيب، مفصولة بفواصل. مثال: تشطيب كامل، نصف تشطيب، بدون تشطيب، سوبر لوكس') ?></span>
                </div>
            </section>
        </div>

    </div>

    <!-- Submit Actions -->
    <div class="form-actions form-actions-sticky">
        <button type="submit" class="btn btn-primary btn-lg">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                <polyline points="17 21 17 13 7 13 7 21"/>
                <polyline points="7 3 7 8 15 8"/>
            </svg>
            <span><?= __('حفظ التغييرات') ?></span>
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('aria-controls');

            // Update buttons
            tabButtons.forEach(b => {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');

            // Update panels
            tabPanels.forEach(panel => {
                if (panel.id === targetId) {
                    panel.hidden = false;
                    panel.classList.add('active');
                } else {
                    panel.hidden = true;
                    panel.classList.remove('active');
                }
            });
        });
    });

    // Color input sync
    document.querySelectorAll('.color-input-wrapper').forEach(wrapper => {
        const colorInput = wrapper.querySelector('input[type="color"]');
        const hexInput = wrapper.querySelector('input[type="text"]');

        if (colorInput && hexInput) {
            colorInput.addEventListener('input', function() {
                hexInput.value = this.value.toUpperCase();
            });
            hexInput.addEventListener('input', function() {
                if (/^#[0-9a-fA-F]{6}$/.test(this.value)) {
                    colorInput.value = this.value;
                }
            });
        }
    });

    // Character counters
    document.querySelectorAll('[data-max]').forEach(container => {
        const max = parseInt(container.dataset.max);
        const countEl = container.querySelector('span[id$="-count"]');
        const targetId = countEl?.id.replace('-count', '');
        const target = document.getElementById(targetId);

        if (target && countEl) {
            const updateCount = () => {
                const len = target.value.length;
                countEl.textContent = len;
                countEl.style.color = len > max ? 'var(--color-error)' : '';
            };
            target.addEventListener('input', updateCount);
            updateCount();
        }
    });

    // File input display
    document.querySelectorAll('.file-input').forEach(input => {
        input.addEventListener('change', function() {
            const wrapper = this.closest('.file-upload-wrapper');
            const info = wrapper?.querySelector('.file-upload-info span:last-child');
            if (info && this.files.length > 0) {
                info.textContent = this.files[0].name;
            }
        });
    });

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