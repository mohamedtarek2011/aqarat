<?php
/**
 * Property Listing Template
 * Used by public/properties.php
 */
$locale = app_locale();
$dir = dir_attr();
$properties = $data['properties'] ?? [];
$filters = $data['filters'] ?? [];
$propertyTypes = $data['propertyTypes'] ?? [];
$cities = $data['cities'] ?? [];
$transactionTypes = $data['transactionTypes'] ?? [];
$priceRange = $data['priceRange'] ?? ['min' => 0, 'max' => 0];
$areaRange = $data['areaRange'] ?? ['min' => 0, 'max' => 0];
$maxBedrooms = $data['maxBedrooms'] ?? 0;
$maxBathrooms = $data['maxBathrooms'] ?? 0;
$pagination = $data['pagination'] ?? [];
?>
<!-- Professional Properties Page Header -->
<section class="properties-page-header" aria-labelledby="page-title">
    <div class="container">
        <nav class="breadcrumb" aria-label="مسار التنقل">
            <ol>
                <li><a href="<?= url('/') ?>"><?= __('الرئيسية') ?></a></li>
                <li aria-current="page"><?= __('العقارات المتاحة') ?></li>
            </ol>
        </nav>
        <h1 id="page-title" class="page-title"><?= __('العقارات المتاحة') ?></h1>
        <p class="page-subtitle">
            <?= sprintf(__('تم العثور على %d عقار'), $pagination['total_count'] ?? 0) ?>
        </p>
    </div>
</section>

<section class="properties-listing" aria-labelledby="filters-title">
    <div class="container">
    <div class="container">
        <!-- Filters Sidebar (Desktop) / Filters Top (Mobile) -->
        <div class="filters-wrapper" aria-labelledby="filters-title">
            <h2 id="filters-title" class="visually-hidden"><?= __('الفلاتر') ?></h2>

            <form action="<?= url('properties.php') ?>" method="GET" class="filters-form" id="filters-form">
                <div class="filters-header">
                    <button type="button" class="filters-toggle" id="filters-toggle" aria-expanded="true" aria-controls="filters-content">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span><?= __('الفلاتر') ?></span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="filters-arrow" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <a href="<?= url('properties.php') ?>" class="btn btn-outline btn-sm" id="reset-filters">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 12h18"/>
                            <path d="M19 12l-4 4-4-4"/>
                        </svg>
                        <span><?= __('إعادة تعيين') ?></span>
                    </a>
                </div>

                <div class="filters-content" id="filters-content">
                    <div class="filters-grid">
                        <!-- Type -->
                        <div class="filter-group">
                            <label for="filter-type"><?= __('النوع') ?></label>
                            <select name="type" id="filter-type" class="filter-select">
                                <option value="all"><?= __('جميع الأنواع') ?></option>
                                <?php foreach ($propertyTypes as $type): ?>
                                <option value="<?= e($type) ?>" <?= ($filters['type'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Transaction -->
                        <div class="filter-group">
                            <label for="filter-transaction"><?= __('نوع المعاملة') ?></label>
                            <select name="transaction" id="filter-transaction" class="filter-select">
                                <option value="all"><?= __('جميع المعاملات') ?></option>
                                <option value="بيع" <?= ($filters['transaction'] ?? '') === 'بيع' ? 'selected' : '' ?>><?= __('للبيع') ?></option>
                                <option value="إيجار" <?= ($filters['transaction'] ?? '') === 'إيجار' ? 'selected' : '' ?>><?= __('للإيجار') ?></option>
                            </select>
                        </div>

                        <!-- City -->
                        <div class="filter-group">
                            <label for="filter-city"><?= __('المدينة') ?></label>
                            <select name="city" id="filter-city" class="filter-select">
                                <option value="all"><?= __('جميع المدن') ?></option>
                                <?php foreach ($cities as $city): ?>
                                <option value="<?= e($city) ?>" <?= ($filters['city'] ?? '') === $city ? 'selected' : '' ?>><?= e($city) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div class="filter-group filter-range">
                            <label><?= __('نطاق السعر') ?></label>
                            <div class="range-inputs">
                                <div class="filter-group">
                                    <label class="visually-hidden"><?= __('أقل سعر') ?></label>
                                    <input type="number" name="min_price" id="filter-min-price" class="filter-input" placeholder="<?= __('الأقل') ?>" value="<?= e($filters['min_price'] ?? '') ?>" min="0">
                                </div>
                                <div class="filter-group">
                                    <label class="visually-hidden"><?= __('أعلى سعر') ?></label>
                                    <input type="number" name="max_price" id="filter-max-price" class="filter-input" placeholder="<?= __('الأعلى') ?>" value="<?= e($filters['max_price'] ?? '') ?>" min="0">
                                </div>
                            </div>
                            <div class="range-values">
                                <span class="range-min"><?= format_number($priceRange['min']) ?> ج.م</span>
                                <span class="range-max"><?= format_number($priceRange['max']) ?> ج.م</span>
                            </div>
                        </div>

                        <!-- Bedrooms -->
                        <div class="filter-group">
                            <label for="filter-bedrooms"><?= __('غرف النوم') ?></label>
                            <select name="bedrooms" id="filter-bedrooms" class="filter-select">
                                <option value=""><?= __('أي عدد') ?></option>
                                <?php for ($i = 1; $i <= $maxBedrooms; $i++): ?>
                                <option value="<?= $i ?>" <?= ($filters['bedrooms'] ?? '') == $i ? 'selected' : '' ?>><?= $i ?>+</option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <!-- Bathrooms -->
                        <div class="filter-group">
                            <label for="filter-bathrooms"><?= __('الحمامات') ?></label>
                            <select name="bathrooms" id="filter-bathrooms" class="filter-select">
                                <option value=""><?= __('أي عدد') ?></option>
                                <?php for ($i = 1; $i <= $maxBathrooms; $i++): ?>
                                <option value="<?= $i ?>" <?= ($filters['bathrooms'] ?? '') == $i ? 'selected' : '' ?>><?= $i ?>+</option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <!-- Area Range -->
                        <div class="filter-group filter-range">
                            <label><?= __('المساحة (م²)') ?></label>
                            <div class="range-inputs">
                                <div class="filter-group">
                                    <label class="visually-hidden"><?= __('أقل مساحة') ?></label>
                                    <input type="number" name="min_area" id="filter-min-area" class="filter-input" placeholder="<?= __('الأقل') ?>" value="<?= e($filters['min_area'] ?? '') ?>" min="0">
                                </div>
                                <div class="filter-group">
                                    <label class="visually-hidden"><?= __('أعلى مساحة') ?></label>
                                    <input type="number" name="max_area" id="filter-max-area" class="filter-input" placeholder="<?= __('الأعلى') ?>" value="<?= e($filters['max_area'] ?? '') ?>" min="0">
                                </div>
                            </div>
                            <div class="range-values">
                                <span class="range-min"><?= format_number($areaRange['min']) ?> م²</span>
                                <span class="range-max"><?= format_number($areaRange['max']) ?> م²</span>
                            </div>
                        </div>

                        <!-- Search -->
                        <div class="filter-group filter-search">
                            <label for="filter-search"><?= __('البحث') ?></label>
                            <div class="search-wrapper">
                                <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8"/>
                                    <path d="M21 21l-4.35-4.35"/>
                                </svg>
                                <input type="search" name="search" id="filter-search" class="filter-input" placeholder="<?= __('ابحث عن عقار...') ?>" value="<?= e($filters['search'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- Featured -->
                        <div class="filter-group filter-checkbox">
                            <label class="checkbox-label">
                                <input type="checkbox" name="featured" value="1" <?= (!empty($filters['featured'])) ? 'checked' : '' ?>>
                                <span><?= __('عقارات مميزة فقط') ?></span>
                            </label>
                        </div>

                        <!-- Sort -->
                        <div class="filter-group filter-sort">
                            <label for="filter-sort"><?= __('ترتيب حسب') ?></label>
                            <select name="sort" id="filter-sort" class="filter-select">
                                <option value="newest" <?= ($filters['order_by'] ?? 'created_at') === 'created_at' && ($filters['order_dir'] ?? 'DESC') === 'DESC' ? 'selected' : '' ?>><?= __('الأحدث أولاً') ?></option>
                                <option value="oldest" <?= ($filters['order_by'] ?? 'created_at') === 'created_at' && ($filters['order_dir'] ?? 'DESC') === 'ASC' ? 'selected' : '' ?>><?= __('الأقدم أولاً') ?></option>
                                <option value="price_low" <?= ($filters['order_by'] ?? '') === 'price' && ($filters['order_dir'] ?? '') === 'ASC' ? 'selected' : '' ?>><?= __('السعر: من الأقل للأعلى') ?></option>
                                <option value="price_high" <?= ($filters['order_by'] ?? '') === 'price' && ($filters['order_dir'] ?? '') === 'DESC' ? 'selected' : '' ?>><?= __('السعر: من الأعلى للأقل') ?></option>
                                <option value="area_large" <?= ($filters['order_by'] ?? '') === 'area' && ($filters['order_dir'] ?? '') === 'DESC' ? 'selected' : '' ?>><?= __('المساحة: الأكبر أولاً') ?></option>
                                <option value="area_small" <?= ($filters['order_by'] ?? '') === 'area' && ($filters['order_dir'] ?? '') === 'ASC' ? 'selected' : '' ?>><?= __('المساحة: الأصغر أولاً') ?></option>
                            </select>
                        </div>

                        <!-- Submit -->
                        <div class="filter-group filter-submit">
                            <button type="submit" class="btn btn-primary btn-full">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8"/>
                                    <path d="M21 21l-4.35-4.35"/>
                                </svg>
                                <span><?= __('تطبيق الفلاتر') ?></span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Properties Grid -->
        <div class="properties-results" aria-label="<?= __('نتائج البحث') ?>">
            <div class="results-header">
                <div class="results-count">
                    <span class="count-number"><?= $pagination['total_count'] ?? 0 ?></span>
                    <span><?= __('عقار تم العثور عليه') ?></span>
                </div>
                <div class="results-view">
                    <button class="view-btn active" aria-label="<?= __('عرض بطاقات') ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                        </svg>
                    </button>
                    <button class="view-btn" aria-label="<?= __('عرض قائمة') ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="3" y1="6" x2="21" y2="6"/>
                            <line x1="3" y1="12" x2="21" y2="12"/>
                            <line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <?php if (!empty($properties)): ?>
            <div class="properties-grid" role="list">
                <?php foreach ($properties as $property): ?>
                <article class="property-card" role="listitem">
                    <div class="property-image">
                        <?php if (!empty($property['main_image'])): ?>
                        <a href="<?= url("property.php?id={$property['id']}") ?>">
                            <img src="<?= upload_asset($property['main_image']) ?>"
                                 alt="<?= e($property['title']) ?>"
                                 loading="lazy"
                                 width="400"
                                 height="300">
                            <?php if ($property['status'] === 'sold'): ?>
                            <div class="sold-badge-overlay">
                                <span class="sold-badge">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    <?= __('تم البيع') ?>
                                </span>
                            </div>
                            <?php endif; ?>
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
                            <a href="<?= url("property/{$property['slug']}") ?>"><?= e($property['title']) ?></a>
                        </h3>

                        <?php if (!empty($property['description'])): ?>
                        <p class="property-excerpt"><?= truncate(strip_tags($property['description']), 120) ?></p>
                        <?php endif; ?>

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
                                <button type="button" class="btn btn-icon btn-compare" onclick="addToCompare(<?= (int)$property['id'] ?>)" aria-label="<?= __('أضف للمقارنة') ?>">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M7 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4M7 7v3m10 0v-3m-10 10h10"/>
                                    </svg>
                                </button>
                                <a href="<?= url("property/{$property['slug']}") ?>" class="btn btn-outline btn-sm">
                                    <span><?= __('عرض التفاصيل') ?></span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <polyline points="9 18 15 12 9 6"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <h3><?= __('لا توجد عقارات مطابقة') ?></h3>
                <p><?= __('حاول تعديل معايير البحث أو عرض جميع العقارات') ?></p>
                <a href="<?= url('properties.php') ?>" class="btn btn-primary">
                    <span><?= __('إعادة تعيين الفلاتر') ?></span>
                </a>
            </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
            <nav class="pagination" aria-label="<?= __('ترقيم الصفحات') ?>">
                <ul class="pagination-list">
                    <?php
                    $currentPage = $pagination['current_page'] ?? 1;
                    $totalPages = $pagination['total_pages'] ?? 1;
                    $queryParams = $_GET;
                    unset($queryParams['page']);

                    $buildUrl = function($page) use ($queryParams) {
                        $params = $queryParams;
                        $params['page'] = $page;
                        return url('properties.php') . '?' . http_build_query($params);
                    };
                    ?>

                    <?php if ($currentPage > 1): ?>
                    <li><a href="<?= $buildUrl(1) ?>" class="pagination-link" aria-label="<?= __('الصفحة الأولى') ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="11 17 6 12 11 7"/><polyline points="17 17 12 12 17 7"/></svg></a></li>
                    <li><a href="<?= $buildUrl($currentPage - 1) ?>" class="pagination-link" aria-label="<?= __('السابق') ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg></a></li>
                    <?php endif; ?>

                    <?php
                    $start = max(1, $currentPage - 2);
                    $end = min($totalPages, $currentPage + 2);

                    if ($start > 1) {
                        echo '<li><span class="pagination-ellipsis" aria-hidden="true">...</span></li>';
                    }

                    for ($i = $start; $i <= $end; $i++):
                    ?>
                    <li>
                        <?php if ($i === $currentPage): ?>
                        <span class="pagination-current" aria-current="page" aria-label="<?= sprintf(__('الصفحة الحالية: %d'), $i) ?>"><?= $i ?></span>
                        <?php else: ?>
                        <a href="<?= $buildUrl($i) ?>" class="pagination-link" aria-label="<?= sprintf(__('الصفحة %d'), $i) ?>"><?= $i ?></a>
                        <?php endif; ?>
                    </li>
                    <?php endfor; ?>

                    <?php if ($end < $totalPages): ?>
                    <li><span class="pagination-ellipsis" aria-hidden="true">...</span></li>
                    <?php endif; ?>

                    <?php if ($currentPage < $totalPages): ?>
                    <li><a href="<?= $buildUrl($currentPage + 1) ?>" class="pagination-link" aria-label="<?= __('التالي') ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg></a></li>
                    <li><a href="<?= $buildUrl($totalPages) ?>" class="pagination-link" aria-label="<?= __('الصفحة الأخيرة') ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="13 17 18 12 13 7"/><polyline points="19 17 24 12 19 7"/></svg></a></li>
                    <?php endif; ?>
                </ul>

                <div class="pagination-info">
                    <?= sprintf(__('عرض %d إلى %d من %d عقار'),
                        $pagination['offset'] + 1 ?? 1,
                        min(($pagination['offset'] ?? 0) + ($pagination['per_page'] ?? 12), $pagination['total_count'] ?? 0),
                        $pagination['total_count'] ?? 0
                    ) ?>
                </div>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Filters toggle script moved to end of file for proper execution -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filters toggle (mobile)
    const toggle = document.getElementById('filters-toggle');
    const content = document.getElementById('filters-content');
    const arrow = document.querySelector('.filters-arrow');

    if (toggle && content) {
        let isOpen = true;

        toggle.addEventListener('click', function() {
            isOpen = !isOpen;
            content.classList.toggle('visible', isOpen);
            toggle.setAttribute('aria-expanded', isOpen);
            arrow.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
        });
    }

    // Auto-submit on range inputs change (optional enhancement)
    const priceInputs = document.querySelectorAll('input[name="min_price"], input[name="max_price"]');
    priceInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Only submit if both fields have values or both are empty
            const min = document.querySelector('input[name="min_price"]').value;
            const max = document.querySelector('input[name="max_price"]').value;
            if ((min && max) || (!min && !max)) {
                document.getElementById('filters-form').submit();
            }
        });
    });
});
</script>