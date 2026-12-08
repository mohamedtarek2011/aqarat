<?php
/**
 * Homepage Template
 */
$locale = app_locale();
$dir = dir_attr();
?>
<!-- Hero Section -->
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-background" aria-hidden="true">
        <div class="hero-gradient"></div>
    </div>
    <div class="container">
        <div class="hero-content">
            <h1 id="hero-title" class="hero-title"><?= __('ابحث عن عقارك المثالي في مصر') ?></h1>
            <p class="hero-subtitle"><?= __('نقدم أفضل العروض العقارية في القاهرة، الجيزة، الإسكندرية، الساحل الشمالي، والعاصمة الإدارية') ?></p>

            <!-- Search Form -->
            <form action="<?= url('properties.php') ?>" method="GET" class="hero-search" role="search" aria-label="<?= __('البحث عن عقار') ?>">
                <div class="search-fields">
                    <div class="search-field">
                        <label for="hero-search" class="visually-hidden"><?= __('الكلمات المفتاحية') ?></label>
                        <svg class="field-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="M21 21l-4.35-4.35"/>
                        </svg>
                        <input type="search" name="search" id="hero-search" class="search-input" placeholder="<?= __('ابحث عن شقة، فيلا، أرض، محل، أو شاليه...') ?>" autocomplete="off">
                    </div>

                    <div class="search-field">
                        <label for="hero-type" class="visually-hidden"><?= __('النوع') ?></label>
                        <svg class="field-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <select name="type" id="hero-type" class="search-select">
                            <option value="all"><?= __('جميع الأنواع') ?></option>
                            <?php foreach ($propertyTypes as $type): ?>
                            <option value="<?= e($type) ?>"><?= e($type) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="search-field">
                        <label for="hero-city" class="visually-hidden"><?= __('المدينة') ?></label>
                        <svg class="field-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <select name="city" id="hero-city" class="search-select">
                            <option value="all"><?= __('جميع المدن') ?></option>
                            <?php foreach ($cities as $city): ?>
                            <option value="<?= e($city) ?>"><?= e($city) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="search-field">
                        <label for="hero-transaction" class="visually-hidden"><?= __('نوع المعاملة') ?></label>
                        <svg class="field-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        <select name="transaction" id="hero-transaction" class="search-select">
                            <option value="all"><?= __('جميع المعاملات') ?></option>
                            <option value="بيع"><?= __('للبيع') ?></option>
                            <option value="إيجار"><?= __('للإيجار') ?></option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg hero-search-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M21 21l-4.35-4.35"/>
                    </svg>
                    <span><?= __('بحث') ?></span>
                </button>
            </form>

            <p class="hero-hint"><?= __('أو') ?> <a href="<?= url('properties.php') ?>"><?= __('تصفح جميع العقارات') ?></a></p>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="6 9 12 15 18 9"/>
        </svg>
    </div>
</section>

<!-- Featured Properties -->
<?php if (!empty($featuredProperties)): ?>
<section class="section featured-properties" aria-labelledby="featured-title">
    <div class="container">
        <div class="section-header">
            <h2 id="featured-title" class="section-title"><?= __('عقارات مميزة') ?></h2>
            <a href="<?= url('properties.php') ?>" class="section-link">
                <?= __('عرض الكل') ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
        </div>

        <div class="properties-grid" role="list">
            <?php foreach ($featuredProperties as $property): ?>
            <article class="property-card featured" role="listitem">
                <div class="property-image">
                    <?php if (!empty($property['main_image'])): ?>
                    <a href="<?= url("property.php?id={$property['id']}") ?>">
                        <img src="<?= upload_asset($property['main_image']) ?>"
                             alt="<?= e($property['title']) ?>"
                             loading="lazy"
                             width="400"
                             height="300">
                    </a>
                    <?php else: ?>
                    <a href="<?= url("property.php?id={$property['id']}") ?>">
                        <div class="property-placeholder">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                        </div>
                    </a>
                    <?php endif; ?>

                    <div class="property-badges">
                        <span class="badge badge-<?= $property['transaction_type'] === 'بيع' ? 'sale' : 'rent' ?>">
                            <?= e($property['transaction_type']) ?>
                        </span>
                        <?php if ($property['featured']): ?>
                        <span class="badge badge-featured">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>
                            <?= __('مميز') ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="property-content">
                    <div class="property-meta">
                        <span class="property-location">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <?= e($property['city']) ?>
                        </span>
                        <span class="property-type"><?= e($property['type']) ?></span>
                    </div>

                    <h3 class="property-title">
                        <a href="<?= url("property.php?id={$property['id']}") ?>"><?= e($property['title']) ?></a>
                    </h3>

                    <div class="property-features">
                        <?php if ($property['bedrooms'] > 0): ?>
                        <span class="feature" aria-label="<?= sprintf(__('%d غرف نوم'), $property['bedrooms']) ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                            <span><?= $property['bedrooms'] ?></span>
                        </span>
                        <?php endif; ?>
                        <?php if ($property['bathrooms'] > 0): ?>
                        <span class="feature" aria-label="<?= sprintf(__('%d حمامات'), $property['bathrooms']) ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5C4.683 3 4 3.683 4 4.5V17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5"/>
                                <line x1="2" y1="20" x2="22" y2="20"/>
                            </svg>
                            <span><?= $property['bathrooms'] ?></span>
                        </span>
                        <?php endif; ?>
                        <?php if ($property['area'] > 0): ?>
                        <span class="feature" aria-label="<?= sprintf(__('%s متر مربع'), format_number($property['area'])) ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M3 21h18"/>
                                <path d="M5 21V7l8-4 8 4v14"/>
                                <path d="M3 21l8-4"/>
                            </svg>
                            <span><?= format_number($property['area']) ?> م²</span>
                        </span>
                        <?php endif; ?>
                    </div>

                    <div class="property-footer">
                        <div class="property-price">
                            <?= format_price((float)$property['price']) ?>
                        </div>
                        <div class="property-actions">
                            <a href="<?= url("property.php?id={$property['id']}") ?>" class="btn btn-outline btn-sm">
                                <?= __('عرض التفاصيل') ?>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Latest Properties -->
<?php if (!empty($latestProperties)): ?>
<section class="section latest-properties" aria-labelledby="latest-title">
    <div class="container">
        <div class="section-header">
            <h2 id="latest-title" class="section-title"><?= __('أحدث العقارات') ?></h2>
            <a href="<?= url('properties.php') ?>" class="section-link">
                <?= __('عرض الكل') ?>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </a>
        </div>

        <div class="properties-grid" role="list">
            <?php foreach ($latestProperties as $property): ?>
            <article class="property-card" role="listitem">
                <div class="property-image">
                    <?php if (!empty($property['main_image'])): ?>
                    <a href="<?= url("property.php?id={$property['id']}") ?>">
                        <img src="<?= upload_asset($property['main_image']) ?>"
                             alt="<?= e($property['title']) ?>"
                             loading="lazy"
                             width="400"
                             height="300">
                    </a>
                    <?php else: ?>
                    <a href="<?= url("property.php?id={$property['id']}") ?>">
                        <div class="property-placeholder">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                        </div>
                    </a>
                    <?php endif; ?>

                    <div class="property-badges">
                        <span class="badge badge-<?= $property['transaction_type'] === 'بيع' ? 'sale' : 'rent' ?>">
                            <?= e($property['transaction_type']) ?>
                        </span>
                    </div>
                </div>

                <div class="property-content">
                    <div class="property-meta">
                        <span class="property-location">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <?= e($property['city']) ?>
                        </span>
                        <span class="property-type"><?= e($property['type']) ?></span>
                    </div>

                    <h3 class="property-title">
                        <a href="<?= url("property.php?id={$property['id']}") ?>"><?= e($property['title']) ?></a>
                    </h3>

                    <div class="property-features">
                        <?php if ($property['bedrooms'] > 0): ?>
                        <span class="feature">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                            <span><?= $property['bedrooms'] ?></span>
                        </span>
                        <?php endif; ?>
                        <?php if ($property['bathrooms'] > 0): ?>
                        <span class="feature">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5C4.683 3 4 3.683 4 4.5V17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5"/>
                                <line x1="2" y1="20" x2="22" y2="20"/>
                            </svg>
                            <span><?= $property['bathrooms'] ?></span>
                        </span>
                        <?php endif; ?>
                        <?php if ($property['area'] > 0): ?>
                        <span class="feature">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M3 21h18"/>
                                <path d="M5 21V7l8-4 8 4v14"/>
                                <path d="M3 21l8-4"/>
                            </svg>
                            <span><?= format_number($property['area']) ?> م²</span>
                        </span>
                        <?php endif; ?>
                    </div>

                    <div class="property-footer">
                        <div class="property-price">
                            <?= format_price((float)$property['price']) ?>
                        </div>
                        <div class="property-actions">
                            <a href="<?= url("property.php?id={$property['id']}") ?>" class="btn btn-outline btn-sm">
                                <?= __('عرض التفاصيل') ?>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Why Choose Us -->
<section class="section why-choose-us" aria-labelledby="why-title">
    <div class="container">
        <h2 id="why-title" class="section-title text-center"><?= __('لماذا تختارنا؟') ?></h2>
        <div class="features-grid">
            <?php
            $features = [
                'verified' => ['icon' => 'shield-check', 'title' => 'verified', 'desc' => 'verified'],
                'support' => ['icon' => 'headphones', 'title' => 'support', 'desc' => 'support'],
                'best_price' => ['icon' => 'tag', 'title' => 'best_price', 'desc' => 'best_price'],
                'easy_process' => ['icon' => 'check-circle', 'title' => 'easy_process', 'desc' => 'easy_process'],
            ];
            foreach ($features as $key => $feature):
            ?>
            <div class="feature-card">
                <div class="feature-icon">
                    <?php if ($feature['icon'] === 'shield-check'): ?>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                    <?php elseif ($feature['icon'] === 'headphones'): ?>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"/>
                        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/>
                    </svg>
                    <?php elseif ($feature['icon'] === 'tag'): ?>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                        <line x1="7" y1="7" x2="7.01" y2="7.01"/>
                    </svg>
                    <?php elseif ($feature['icon'] === 'check-circle'): ?>
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    <?php endif; ?>
                </div>
                <h3><?= __($feature['title']) ?></h3>
                <p><?= __($feature['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section cta-section" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta-content">
            <h2 id="cta-title"><?= __('لم تجد ما تبحث عنه؟') ?></h2>
            <p><?= __('فريقنا جاهز لمساعدتك في العثور على العقار المثالي. تواصل معنا الآن.') ?></p>
            <div class="cta-actions">
                <a href="<?= url('contact.php') ?>" class="btn btn-primary btn-lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                    <span><?= __('اتصل بنا') ?></span>
                </a>
                <a href="<?= whatsapp_url() ?>" class="btn btn-secondary btn-lg" target="_blank" rel="noopener noreferrer">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M17.472 14.382C17.232 13.974 16.368 13.878 15.912 14.022C15.192 14.238 14.352 14.91 13.512 16.326C12.672 17.742 10.752 18.126 9.108 17.106C7.464 16.086 6.54 14.382 6.54 12.33C6.54 10.842 7.056 9.534 7.896 8.49C8.736 7.446 10.008 6.582 11.592 6.222C12.312 6.054 13.248 6.03 13.824 6.03C14.244 6.03 14.688 6.066 15.084 6.114C15.684 6.162 16.296 6.258 16.83 6.45C17.364 6.642 17.772 6.942 18.048 7.326C18.324 7.71 18.402 8.13 18.306 8.538C18.21 8.958 18.006 9.366 17.73 9.762C17.394 10.23 16.992 10.674 16.62 11.13C15.42 12.426 14.634 13.506 14.634 13.506C14.562 13.758 14.622 13.998 14.85 14.13C15.078 14.25 15.384 14.322 15.702 14.34C16.056 14.358 16.512 14.334 16.92 14.274C17.172 14.244 17.652 14.13 17.838 13.974C18.024 13.818 18.102 13.578 17.958 13.434C17.79 13.278 17.574 13.2 17.472 13.092L17.472 14.382ZM12 2C6.486 2 2 6.486 2 12C2 14.202 3.174 16.2 5.1 17.568L3.282 21.882L7.608 20.07C8.94 21.978 10.896 23.16 12.996 23.16C18.51 23.16 23.16 18.51 23.16 12C23.16 6.486 18.51 2 12 2Z" fill="currentColor"/>
                    </svg>
                    <span><?= __('واتساب') ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Inline Scripts for Homepage -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hero search form enhancement
    const heroSearch = document.querySelector('.hero-search');
    if (heroSearch) {
        heroSearch.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="search"]');
            if (searchInput && searchInput.value.trim() === '') {
                searchInput.removeAttribute('name');
            }
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
</script>