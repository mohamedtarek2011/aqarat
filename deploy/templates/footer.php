<?php
/**
 * Footer Template
 * Used by main layout
 */
$locale = app_locale();
$dir = dir_attr();
$officeName = get_office_name();
$logo = get_logo();
$primaryColor = get_primary_color();
$secondaryColor = get_secondary_color();
$currentYear = date('Y');
?>
<footer class="site-footer" role="contentinfo">
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- About / Brand -->
                <div class="footer-brand">
                    <a href="<?= url('/') ?>" class="footer-logo" aria-label="<?= e($officeName) ?>">
                        <img src="<?= e($logo) ?>" alt="<?= e($officeName) ?>" class="footer-logo-img" loading="lazy">
                        <span class="footer-logo-text"><?= e($officeName) ?></span>
                    </a>
                    <p class="footer-tagline"><?= __('أفضل العروض العقارية في مصر - شقق، فلل، أراضٍ، محلات، وشاليهات في أفضل المواقع') ?></p>

                    <!-- Social Links -->
                    <div class="footer-social" role="list" aria-label="<?= __('تابعنا على وسائل التواصل') ?>">
                        <?php $social = [
                            'facebook' => ['url' => setting('facebook_url', '#'), 'icon' => 'facebook', 'label' => 'Facebook'],
                            'twitter' => ['url' => setting('twitter_url', '#'), 'icon' => 'twitter', 'label' => 'Twitter'],
                            'instagram' => ['url' => setting('instagram_url', '#'), 'icon' => 'instagram', 'label' => 'Instagram'],
                            'linkedin' => ['url' => setting('linkedin_url', '#'), 'icon' => 'linkedin', 'label' => 'LinkedIn'],
                            'youtube' => ['url' => setting('youtube_url', '#'), 'icon' => 'youtube', 'label' => 'YouTube'],
                        ]; ?>
                        <?php foreach ($social as $key => $item): ?>
                            <?php if ($item['url'] && $item['url'] !== '#'): ?>
                            <a href="<?= e($item['url']) ?>" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="<?= e($item['label']) ?>" role="listitem">
                                <?php if ($key === 'facebook'): ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                                <?php elseif ($key === 'twitter'): ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                                <?php elseif ($key === 'instagram'): ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                <?php elseif ($key === 'linkedin'): ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                                <?php elseif ($key === 'youtube'): ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
                                <?php endif; ?>
                            </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-links">
                    <h3 class="footer-title"><?= __('روابط سريعة') ?></h3>
                    <nav aria-label="<?= __('روابط سريعة') ?>">
                        <ul class="footer-link-list">
                            <li><a href="<?= url('/') ?>"><?= __('الرئيسية') ?></a></li>
                            <li><a href="<?= url('properties.php') ?>"><?= __('العقارات') ?></a></li>
                            <li><a href="<?= url('#about') ?>"><?= __('من نحن') ?></a></li>
                            <li><a href="<?= url('contact.php') ?>"><?= __('اتصل بنا') ?></a></li>
                            <li><a href="<?= url('admin/login.php') ?>"><?= __('لوحة التحكم') ?></a></li>
                        </ul>
                    </nav>
                </div>

                <!-- Property Types -->
                <div class="footer-links">
                    <h3 class="footer-title"><?= __('أنواع العقارات') ?></h3>
                    <nav aria-label="<?= __('أنواع العقارات') ?>">
                        <ul class="footer-link-list">
                            <?php foreach (get_property_types() as $type): ?>
                            <li><a href="<?= url('properties.php?type=' . urlencode($type)) ?>"><?= e($type) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                </div>

                <!-- Cities -->
                <div class="footer-links">
                    <h3 class="footer-title"><?= __('المدن') ?></h3>
                    <nav aria-label="<?= __('المدن') ?>">
                        <ul class="footer-link-list">
                            <?php foreach (get_cities() as $city): ?>
                            <li><a href="<?= url('properties.php?city=' . urlencode($city)) ?>"><?= e($city) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                </div>

                <!-- Contact Info -->
                <div class="footer-contact">
                    <h3 class="footer-title"><?= __('معلومات التواصل') ?></h3>
                    <address class="footer-address" aria-label="<?= __('عنوان المكتب') ?>">
                        <?php $address = setting('office_address', ''); ?>
                        <?php if ($address): ?>
                        <div class="contact-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span><?= e($address) ?></span>
                        </div>
                        <?php endif; ?>

                        <?php $phone = setting('office_phone', ''); ?>
                        <?php if ($phone): ?>
                        <div class="contact-item">
                            <a href="tel:<?= e($phone) ?>" aria-label="<?= __('هاتف المكتب') ?>">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                                <span><?= e($phone) ?></span>
                            </a>
                        </div>
                        <?php endif; ?>

                        <?php $email = setting('office_email', ''); ?>
                        <?php if ($email): ?>
                        <div class="contact-item">
                            <a href="mailto:<?= e($email) ?>" aria-label="<?= __('بريد المكتب الإلكتروني') ?>">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                                <span><?= e($email) ?></span>
                            </a>
                        </div>
                        <?php endif; ?>

                        <?php $whatsapp = setting('whatsapp_number', ''); ?>
                        <?php if ($whatsapp): ?>
                        <div class="contact-item">
                            <a href="<?= whatsapp_url() ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= __('واتساب') ?>">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M17.472 14.382C17.232 13.974 16.368 13.878 15.912 14.022C15.192 14.238 14.352 14.91 13.512 16.326C12.672 17.742 10.752 18.126 9.108 17.106C7.464 16.086 6.54 14.382 6.54 12.33C6.54 10.842 7.056 9.534 7.896 8.49C8.736 7.446 10.008 6.582 11.592 6.222C12.312 6.054 13.248 6.03 13.824 6.03C14.244 6.03 14.688 6.066 15.084 6.114C15.684 6.162 16.296 6.258 16.83 6.45C17.364 6.642 17.772 6.942 18.048 7.326C18.324 7.71 18.402 8.13 18.306 8.538C18.21 8.958 18.006 9.366 17.73 9.762C17.394 10.23 16.992 10.674 16.62 11.13C15.42 12.426 14.634 13.506 14.634 13.506C14.562 13.758 14.622 13.998 14.85 14.13C15.078 14.25 15.384 14.322 15.702 14.34C16.056 14.358 16.512 14.334 16.92 14.274C17.172 14.244 17.652 14.13 17.838 13.974C18.024 13.818 18.102 13.578 17.958 13.434C17.79 13.278 17.574 13.2 17.472 13.092L17.472 14.382ZM12 2C6.486 2 2 6.486 2 12C2 14.202 3.174 16.2 5.1 17.568L3.282 21.882L7.608 20.07C8.94 21.978 10.896 23.16 12.996 23.16C18.51 23.16 23.16 18.51 23.16 12C23.16 6.486 18.51 2 12 2Z" fill="currentColor"/>
                                </svg>
                                <span><?= __('واتساب: ') . e($whatsapp) ?></span>
                            </a>
                        </div>
                        <?php endif; ?>
                    </address>

                    <!-- Working Hours -->
                    <?php $hours = setting('working_hours', 'السبت - الخميس: 9 صباحاً - 6 مساءً'); ?>
                    <?php if ($hours): ?>
                    <div class="working-hours">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <span><?= e($hours) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <p class="copyright">
                    &copy; <?= $currentYear ?> <?= e($officeName) ?>. <?= __('جميع الحقوق محفوظة') ?>
                </p>

                <nav class="footer-legal" aria-label="<?= __('الروابط القانونية') ?>">
                    <ul>
                        <li><a href="<?= url('#privacy') ?>"><?= __('سياسة الخصوصية') ?></a></li>
                        <li><a href="<?= url('#terms') ?>"><?= __('شروط الاستخدام') ?></a></li>
                        <li><a href="<?= url('#cookies') ?>"><?= __('ملفات تعريف الارتباط') ?></a></li>
                    </ul>
                </nav>

                <!-- Language Links for SEO -->
                <div class="footer-lang-links" aria-label="<?= __('إصدارات اللغة') ?>">
                    <a href="<?= url('/?lang=ar') ?>" class="footer-lang-link <?= $locale === 'ar' ? 'active' : '' ?>" hreflang="ar" aria-current="<?= $locale === 'ar' ? 'true' : 'false' ?>">
                        🇪🇬 <?= __('العربية') ?>
                    </a>
                    <span class="lang-separator" aria-hidden="true">|</span>
                    <a href="<?= url('/?lang=en') ?>" class="footer-lang-link <?= $locale === 'en' ? 'active' : '' ?>" hreflang="en" aria-current="<?= $locale === 'en' ? 'true' : 'false' ?>">
                        🇺🇸 <?= __('English') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Newsletter Modal (Optional) -->
<div class="modal" id="newsletter-modal" role="dialog" aria-modal="true" aria-labelledby="newsletter-title" hidden>
    <div class="modal-overlay" data-modal-close></div>
    <div class="modal-content">
        <button class="modal-close" data-modal-close aria-label="<?= __('إغلاق') ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
        <div class="modal-header">
            <h2 id="newsletter-title"><?= __('اشترك في نشرتنا البريدية') ?></h2>
            <p><?= __('احصل على أحدث العروض العقارية مباشرة في بريدك الإلكتروني') ?></p>
        </div>
        <form class="newsletter-form" action="<?= url('api/newsletter.php') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="newsletter-email" class="visually-hidden"><?= __('بريدك الإلكتروني') ?></label>
                <input type="email" name="email" id="newsletter-email" class="form-input" placeholder="<?= __('بريدك الإلكتروني') ?>" required autocomplete="email" aria-describedby="newsletter-help">
                <span id="newsletter-help" class="form-help"><?= __('لن نشارك بريدك مع أي طرف ثالث') ?></span>
            </div>
            <button type="submit" class="btn btn-primary"><?= __('اشتراك') ?></button>
        </form>
    </div>
</div>