<?php
/**
 * Contact Page Template
 */
$locale = app_locale();
$dir = dir_attr();
$officeName = get_office_name();
$logo = get_logo();
$whatsappNumber = setting('whatsapp_number', '01000000000');
?>
<section class="page-header-section" aria-labelledby="page-title">
    <div class="container">
        <nav class="breadcrumb" aria-label="مسار التنقل">
            <ol>
                <li><a href="<?= url('/') ?>"><?= __('الرئيسية') ?></a></li>
                <li aria-current="page"><?= __('اتصل بنا') ?></li>
            </ol>
        </nav>
        <h1 id="page-title" class="page-title"><?= __('اتصل بنا') ?></h1>
        <p class="page-subtitle"><?= __('نحن هنا للمساعدة. تواصل معنا وسنرد عليك في أقرب وقت ممكن.') ?></p>
    </div>
</section>

<section class="section contact-section" aria-labelledby="contact-title">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <h2 id="contact-title" class="section-title"><?= __('أرسل لنا رسالة') ?></h2>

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

                <form action="<?= url('contact.php') ?>" method="POST" class="contact-form" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name"><?= __('الاسم الكامل') ?> <span class="required" aria-hidden="true">*</span></label>
                            <input type="text" name="name" id="name" class="form-input" value="<?= e(old('name')) ?>" required autocomplete="name" aria-describedby="name-help">
                            <span id="name-help" class="form-help"><?= __('اسمك كما يظهر في بطاقة الهوية') ?></span>
                            <?php if ($error = \App\Core\Session::get('errors.name')): ?>
                            <span class="form-error"><?= e($error) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label for="email"><?= __('البريد الإلكتروني') ?> <span class="required" aria-hidden="true">*</span></label>
                            <input type="email" name="email" id="email" class="form-input" value="<?= e(old('email')) ?>" required autocomplete="email" aria-describedby="email-help">
                            <span id="email-help" class="form-help"><?= __('سنتواصل معك عبر هذا البريد') ?></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone"><?= __('رقم الهاتف') ?></label>
                            <input type="tel" name="phone" id="phone" class="form-input" value="<?= e(old('phone')) ?>" autocomplete="tel" aria-describedby="phone-help">
                            <span id="phone-help" class="form-help"><?= __('اختياري - للتواصل السريع') ?></span>
                        </div>
                        <div class="form-group">
                            <label for="subject"><?= __('الموضوع') ?></label>
                            <select name="subject" id="subject" class="form-select">
                                <option value=""><?= __('اختر الموضوع') ?></option>
                                <option value="استفسار عن عقار" <?= old('subject') === 'استفسار عن عقار' ? 'selected' : '' ?>><?= __('استفسار عن عقار') ?></option>
                                <option value="طلب معاينة" <?= old('subject') === 'طلب معاينة' ? 'selected' : '' ?>><?= __('طلب معاينة') ?></option>
                                <option value="شراكة/تعاون" <?= old('subject') === 'شراكة/تعاون' ? 'selected' : '' ?>><?= __('شراكة/تعاون') ?></option>
                                <option value="شكوى/اقتراح" <?= old('subject') === 'شكوى/اقتراح' ? 'selected' : '' ?>><?= __('شكوى/اقتراح') ?></option>
                                <option value="أخرى" <?= old('subject') === 'أخرى' ? 'selected' : '' ?>><?= __('أخرى') ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message"><?= __('الرسالة') ?> <span class="required" aria-hidden="true">*</span></label>
                        <textarea name="message" id="message" class="form-textarea" rows="6" required aria-describedby="message-help"><?= e(old('message')) ?></textarea>
                        <span id="message-help" class="form-help"><?= __('اكتب رسالتك هنا... (الحد الأدنى 10 أحرف)') ?></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-full">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M22 2L11 13"/>
                            <path d="M22 2l-7 20-4-9-9-4 20-7z"/>
                        </svg>
                        <span><?= __('إرسال الرسالة') ?></span>
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info-wrapper">
                <h2 class="section-title"><?= __('معلومات التواصل') ?></h2>

                <div class="contact-info-cards">
                    <!-- Address -->
                    <?php $address = setting('office_address', ''); ?>
                    <?php if ($address): ?>
                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div class="contact-content">
                            <h3><?= __('العنوان') ?></h3>
                            <address><?= e($address) ?></address>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Phone -->
                    <?php $phone = setting('office_phone', ''); ?>
                    <?php if ($phone): ?>
                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                        </div>
                        <div class="contact-content">
                            <h3><?= __('الهاتف') ?></h3>
                            <a href="tel:<?= e($phone) ?>"><?= e($phone) ?></a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Email -->
                    <?php $email = setting('office_email', ''); ?>
                    <?php if ($email): ?>
                    <div class="contact-card">
                        <div class="contact-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <div class="contact-content">
                            <h3><?= __('البريد الإلكتروني') ?></h3>
                            <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- WhatsApp -->
                    <?php if ($whatsappNumber): ?>
                    <div class="contact-card contact-card-primary">
                        <div class="contact-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M17.472 14.382C17.232 13.974 16.368 13.878 15.912 14.022C15.192 14.238 14.352 14.91 13.512 16.326C12.672 17.742 10.752 18.126 9.108 17.106C7.464 16.086 6.54 14.382 6.54 12.33C6.54 10.842 7.056 9.534 7.896 8.49C8.736 7.446 10.008 6.582 11.592 6.222C12.312 6.054 13.248 6.03 13.824 6.03C14.244 6.03 14.688 6.066 15.084 6.114C15.684 6.162 16.296 6.258 16.83 6.45C17.364 6.642 17.772 6.942 18.048 7.326C18.324 7.71 18.402 8.13 18.306 8.538C18.21 8.958 18.006 9.366 17.73 9.762C17.394 10.23 16.992 10.674 16.62 11.13C15.42 12.426 14.634 13.506 14.634 13.506C14.562 13.758 14.622 13.998 14.85 14.13C15.078 14.25 15.384 14.322 15.702 14.34C16.056 14.358 16.512 14.334 16.92 14.274C17.172 14.244 17.652 14.13 17.838 13.974C18.024 13.818 18.102 13.578 17.958 13.434C17.79 13.278 17.574 13.2 17.472 13.092L17.472 14.382ZM12 2C6.486 2 2 6.486 2 12C2 14.202 3.174 16.2 5.1 17.568L3.282 21.882L7.608 20.07C8.94 21.978 10.896 23.16 12.996 23.16C18.51 23.16 23.16 18.51 23.16 12C23.16 6.486 18.51 2 12 2Z" fill="currentColor"/>
                            </svg>
                        </div>
                        <div class="contact-content">
                            <h3><?= __('واتساب') ?></h3>
                            <a href="<?= whatsapp_url() ?>" target="_blank" rel="noopener noreferrer"><?= e($whatsappNumber) ?></a>
                            <p class="contact-note"><?= __('متاح للتواصل الفوري') ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Working Hours -->
                <?php $hours = setting('working_hours', 'السبت - الخميس: 9 صباحاً - 6 مساءً'); ?>
                <?php if ($hours): ?>
                <div class="working-hours-card">
                    <h3><?= __('ساعات العمل') ?></h3>
                    <div class="hours-list">
                        <div class="hour-item">
                            <span><?= __('السبت - الخميس') ?></span>
                            <span><?= __('9:00 ص - 6:00 م') ?></span>
                        </div>
                        <div class="hour-item">
                            <span><?= __('الجمعة') ?></span>
                            <span class="closed"><?= __('مغلق') ?></span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Map Placeholder -->
                <div class="map-placeholder" role="img" aria-label="<?= __('موقع المكتب على الخريطة') ?>">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <p><?= __('موقع المكتب') ?></p>
                    <p class="map-address"><?= e($address ?: 'القاهرة، مصر') ?></p>
                    <a href="https://maps.google.com/?q=<?= urlencode($address ?: 'عقارات مصر، القاهرة') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span><?= __('فتح في خرائط جوجل') ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Contact CTA -->
<section class="section quick-contact" aria-labelledby="quick-contact-title">
    <div class="container">
        <div class="quick-contact-content">
            <h2 id="quick-contact-title"><?= __('تواصل أسرع عبر واتساب') ?></h2>
            <p><?= __('للاستفسارات السريعة وطلب المعاينات، راسلنا مباشرة على واتساب وسنرد عليك خلال دقائق') ?></p>
            <a href="<?= whatsapp_url('مرحباً، أود الاستفسار عن العروض العقارية المتاحة') ?>" class="btn btn-success btn-lg" target="_blank" rel="noopener noreferrer">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M17.472 14.382C17.232 13.974 16.368 13.878 15.912 14.022C15.192 14.238 14.352 14.91 13.512 16.326C12.672 17.742 10.752 18.126 9.108 17.106C7.464 16.086 6.54 14.382 6.54 12.33C6.54 10.842 7.056 9.534 7.896 8.49C8.736 7.446 10.008 6.582 11.592 6.222C12.312 6.054 13.248 6.03 13.824 6.03C14.244 6.03 14.688 6.066 15.084 6.114C15.684 6.162 16.296 6.258 16.83 6.45C17.364 6.642 17.772 6.942 18.048 7.326C18.324 7.71 18.402 8.13 18.306 8.538C18.21 8.958 18.006 9.366 17.73 9.762C17.394 10.23 16.992 10.674 16.62 11.13C15.42 12.426 14.634 13.506 14.634 13.506C14.562 13.758 14.622 13.998 14.85 14.13C15.078 14.25 15.384 14.322 15.702 14.34C16.056 14.358 16.512 14.334 16.92 14.274C17.172 14.244 17.652 14.13 17.838 13.974C18.024 13.818 18.102 13.578 17.958 13.434C17.79 13.278 17.574 13.2 17.472 13.092L17.472 14.382ZM12 2C6.486 2 2 6.486 2 12C2 14.202 3.174 16.2 5.1 17.568L3.282 21.882L7.608 20.07C8.94 21.978 10.896 23.16 12.996 23.16C18.51 23.16 23.16 18.51 23.16 12C23.16 6.486 18.51 2 12 2Z" fill="currentColor"/>
                </svg>
                <span><?= __('مراسلة فورية على واتساب') ?></span>
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation enhancement
    const form = document.querySelector('.contact-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            let valid = true;
            const requiredFields = form.querySelectorAll('[required]');

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('error');
                    valid = false;
                } else {
                    field.classList.remove('error');
                }
            });

            // Email validation
            const emailField = form.querySelector('input[type="email"]');
            if (emailField && emailField.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailField.value)) {
                    emailField.classList.add('error');
                    valid = false;
                }
            }

            if (!valid) {
                e.preventDefault();
                const firstError = form.querySelector('.error');
                if (firstError) {
                    firstError.focus();
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        // Clear error on input
        form.querySelectorAll('input, textarea, select').forEach(field => {
            field.addEventListener('input', function() {
                this.classList.remove('error');
            });
        });
    }
});
</script>