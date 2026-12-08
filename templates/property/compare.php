<?php
/**
 * Compare Properties Template
 * Used by public/compare.php?ids=1,2,3
 */
$locale = app_locale();
$dir = dir_attr();
$properties = $data['properties'] ?? [];
?>
<section class="compare-page" aria-labelledby="compare-title">
    <div class="container">
        <!-- Header -->
        <div class="compare-header">
            <nav class="breadcrumb" aria-label="مسار التنقل">
                <ol>
                    <li><a href="<?= url('/') ?>"><?= __('الرئيسية') ?></a></li>
                    <li><a href="<?= url('properties.php') ?>"><?= __('العقارات') ?></a></li>
                    <li aria-current="page"><?= __('مقارنة العقارات') ?></li>
                </ol>
            </nav>
            <h1 id="compare-title" class="compare-title"><?= __('مقارنة العقارات') ?></h1>
            <p class="compare-subtitle"><?= __('قارن بين ما يصل إلى 3 عقارات جنباً إلى جنب') ?></p>

            <!-- Clear all -->
            <button id="clear-compare" class="btn btn-outline btn-sm" aria-label="<?= __('إلغاء تحديد الكل') ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M3 6h18"/>
                    <path d="M19 6l-4 4-4-4"/>
                </svg>
                <span><?= __('مسح الكل') ?></span>
            </button>
        </div>

        <!-- Empty state -->
        <?php if (empty($properties)): ?>
        <div class="compare-empty">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M14.29 3.29l-7-7a1 1 0 0 0-1.42 0l-7 7a1 1 0 0 0 0 1.42l7 7a1 1 0 0 0 1.42 0l7-7a1 1 0 0 0 0-1.42"/>
                <path d="M14 2h-6M14 2h6M14 2v-6M14 2v6M10 10l-5 5M14 10l5 5M14 14h-6M14 14h6M14 14v-6M14 14v6M20 22h-6M20 22v-6M20 22h-6M20 22v-6"/>
            </svg>
            <h3><?= __('لا توجد عقارات للمقارنة') ?></h3>
            <p><?= __('أضف عقارات من صفحة العقارات للمقارنة بينها') ?></p>
            <a href="<?= url('properties.php') ?>" class="btn btn-primary">
                <span><?= __('تصفح العقارات') ?></span>
            </a>
        </div>
        <?php else: ?>
        <!-- Compare Table -->
        <div class="compare-table-container">
            <table class="compare-table" role="grid" aria-label="<?= __('جدول مقارنة العقارات') ?>">
                <thead>
                    <tr>
                        <th scope="col"><?= __('الميزة') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <th scope="col" class="compare-col">
                            <div class="compare-property-header">
                                <button type="button" class="compare-remove" aria-label="<?= __('إزالة من المقارنة') ?>" data-id="<?= $prop['id'] ?>">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <line x1="18" y1="6" x2="6" y2="18"/>
                                        <line x1="6" y1="6" x2="18" y2="18"/>
                                    </svg>
                                </button>
                                <a href="<?= url("property.php?id={$prop['id']}") ?>" class="compare-property-link">
                                    <span class="compare-property-title"><?= e(truncate($prop['title'], 25)) ?></span>
                                </a>
                            </div>
                            <img src="<?= !empty($prop['main_image']) ? upload_asset($prop['main_image']) : asset('images/placeholder.jpg') ?>" alt="<?= e($prop['title']) ?>" class="compare-property-image" loading="lazy">
                            <span class="compare-property-badge badge-<?= $prop['transaction_type'] === 'بيع' ? 'sale' : 'rent' ?>">
                                <?= e($prop['transaction_type']) ?>
                            </span>
                        </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <!-- Price -->
                    <tr>
                        <th scope="row"><?= __('السعر') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell">
                            <span class="compare-value"><?= format_price((float)$prop['price']) ?></span>
                        </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Area -->
                    <tr>
                        <th scope="row"><?= __('المساحة') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell">
                            <span class="compare-value"><?= $prop['area'] > 0 ? format_number($prop['area']) . ' م²' : __('غير محدد') ?></span>
                        </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Bedrooms -->
                    <tr>
                        <th scope="row"><?= __('غرف النوم') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell">
                            <span class="compare-value"><?= $prop['bedrooms'] > 0 ? $prop['bedrooms'] . ' غرفة' : __('غير محدد') ?></span>
                        </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Bathrooms -->
                    <tr>
                        <th scope="row"><?= __('الحمامات') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell">
                            <span class="compare-value"><?= $prop['bathrooms'] > 0 ? $prop['bathrooms'] . ' حمام' : __('غير محدد') ?></span>
                        </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- City -->
                    <tr>
                        <th scope="row"><?= __('المدينة') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell">
                            <span class="compare-value"><?= e($prop['city']) ?></span>
                        </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Finishing -->
                    <tr>
                        <th scope="row"><?= __('التشطيب') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell">
                            <span class="compare-value"><?= $prop['finishing'] ? e($prop['finishing']) : __('غير محدد') ?></span>
                        </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Floor -->
                    <tr>
                        <th scope="row"><?= __('الدور') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell">
                            <span class="compare-value"><?= $prop['floor'] ? e($prop['floor']) : __('غير محدد') ?></span>
                        </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Price per meter -->
                    <tr>
                        <th scope="row"><?= __('سعر المتر') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell">
                            <span class="compare-value"><?= $prop['price_per_meter'] > 0 ? format_number($prop['price_per_meter']) . ' ج.م/م²' : __('غير محدد') ?></span>
                        </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Down payment 20% -->
                    <tr>
                        <th scope="row"><?= __('المقدم (20%)') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell">
                            <span class="compare-value"><?= $prop['downpayment_20'] > 0 ? format_price($prop['downpayment_20']) : __('غير محدد') ?></span>
                        </td>
                        <?php endforeach; ?>
                    </tr>

                    <!-- Action buttons -->
                    <tr>
                        <th scope="row"><?= __('إجراءات') ?></th>
                        <?php foreach ($properties as $prop): ?>
                        <td class="compare-cell compare-actions">
                            <a href="<?= url("property.php?id={$prop['id']}") ?>" class="btn btn-outline btn-sm btn-full">
                                <span><?= __('عرض التفاصيل') ?></span>
                            </a>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Compare info -->
        <div class="compare-info">
            <p><?= __('يمكنك مقارنة ما يصل إلى 3 عقارات في نفس الوقت. لإضافة عقار، اضغط على زر "أضف للم compara" في كارت العقار.') ?></p>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Compare functionality using localStorage
(function() {
    const STORAGE_KEY = 'aqarat_compare';
    const MAX_COMPARE = 3;

    function getCompare() {
        try {
            const data = localStorage.getItem(STORAGE_KEY);
            return data ? JSON.parse(data) : [];
        } catch (e) {
            return [];
        }
    }

    function saveCompare(ids) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
        updateCompareBadge();
    }

    function addToCompare(id) {
        const ids = getCompare();
        if (ids.includes(id)) return;
        if (ids.length >= MAX_COMPARE) {
            alert('<?= __('لا يمكنك إضافة أكثر من 3 عقارات للمقارنة') ?>');
            return;
        }
        ids.push(id);
        saveCompare(ids);
    }

    function removeFromCompare(id) {
        const ids = getCompare().filter(itemId => itemId !== id);
        saveCompare(ids);
    }

    function clearCompare() {
        saveCompare([]);
    }

    // If on compare page, handle remove buttons
    const removeBtns = document.querySelectorAll('.compare-remove');
    removeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = parseInt(this.getAttribute('data-id'));
            if (id) {
                removeFromCompare(id);
                // Reload page to reflect changes
                window.location.reload();
            }
        });
    });

    // Clear all button
    const clearBtn = document.getElementById('clear-compare');
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            clearCompare();
            window.location.href = '<?= url('compare.php') ?>';
        });
    }

    // Update badge on page load
    function updateCompareBadge() {
        const ids = getCompare();
        const badge = document.querySelector('.compare-badge');
        if (badge) {
            badge.textContent = ids.length;
            badge.style.display = ids.length > 0 ? 'inline-block' : 'none';
        }
    }

    // Initialize on load
    updateCompareBadge();
})();

// Expose addToCompare globally for inline handlers
window.addToCompare = (function() {
    const STORAGE_KEY = 'aqarat_compare';
    const MAX_COMPARE = 3;

    return function(id) {
        try {
            const data = localStorage.getItem(STORAGE_KEY);
            const ids = data ? JSON.parse(data) : [];
            if (ids.includes(id)) return;
            if (ids.length >= MAX_COMPARE) {
                alert('لا يمكنك إضافة أكثر من 3 عقارات للمقارنة');
                return;
            }
            ids.push(id);
            localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));

            // Update badge if exists
            const badge = document.querySelector('.compare-badge');
            if (badge) {
                badge.textContent = ids.length;
                badge.style.display = 'inline-block';
            }
        } catch (e) {
            console.error(e);
        }
    };
})();
</script>