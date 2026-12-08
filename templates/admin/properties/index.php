<?php
/**
 * Admin Properties List View
 */
$locale = app_locale();
$dir = dir_attr();
$csrfToken = $data['csrf_token'] ?? csrf_token();
?>
<!-- Filters -->
<div class="admin-filters" aria-label="<?= __('فلاتر العقارات') ?>">
    <form method="GET" class="filters-form">
        <div class="filters-row">
            <div class="form-group">
                <label for="filter-search" class="visually-hidden"><?= __('بحث') ?></label>
                <input type="search" name="search" id="filter-search" class="form-input" placeholder="<?= __('بحث بالعنوان أو الرقم...') ?>" value="<?= e($filters['search'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="filter-type" class="visually-hidden"><?= __('النوع') ?></label>
                <select name="type" id="filter-type" class="form-select">
                    <option value="all"><?= __('جميع الأنواع') ?></option>
                    <?php foreach ($propertyTypes as $type): ?>
                    <option value="<?= e($type) ?>" <?= ($filters['type'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="filter-transaction" class="visually-hidden"><?= __('المعاملة') ?></label>
                <select name="transaction_type" id="filter-transaction" class="form-select">
                    <option value="all"><?= __('جميع المعاملات') ?></option>
                    <?php foreach ($transactionTypes as $trans): ?>
                    <option value="<?= e($trans) ?>" <?= ($filters['transaction_type'] ?? '') === $trans ? 'selected' : '' ?>><?= e($trans) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="filter-city" class="visually-hidden"><?= __('المدينة') ?></label>
                <select name="city" id="filter-city" class="form-select">
                    <option value="all"><?= __('جميع المدن') ?></option>
                    <?php foreach ($cities as $city): ?>
                    <option value="<?= e($city) ?>" <?= ($filters['city'] ?? '') === $city ? 'selected' : '' ?>><?= e($city) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="filter-status" class="visually-hidden"><?= __('الحالة') ?></label>
                <select name="status" id="filter-status" class="form-select">
                    <option value="all"><?= __('جميع الحالات') ?></option>
                    <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>><?= __('نشط') ?></option>
                    <option value="inactive" <?= ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' ?>><?= __('غير نشط') ?></option>
                    <option value="sold" <?= ($filters['status'] ?? '') === 'sold' ? 'selected' : '' ?>><?= __('مباع') ?></option>
                    <option value="rented" <?= ($filters['status'] ?? '') === 'rented' ? 'selected' : '' ?>><?= __('مؤجر') ?></option>
                </select>
            </div>

            <div class="form-group">
                <label for="filter-featured" class="visually-hidden"><?= __('مميز') ?></label>
                <select name="featured" id="filter-featured" class="form-select">
                    <option value="all"><?= __('الكل') ?></option>
                    <option value="1" <?= ($filters['featured'] ?? '') === '1' ? 'selected' : '' ?>><?= __('مميز فقط') ?></option>
                    <option value="0" <?= ($filters['featured'] ?? '') === '0' ? 'selected' : '' ?>><?= __('غير مميز') ?></option>
                </select>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="3" y1="3" x2="21" y2="21"/>
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2z"/>
                    </svg>
                    <span><?= __('تصفية') ?></span>
                </button>
                <a href="<?= url('admin/properties.php') ?>" class="btn btn-outline">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 12h18"/>
                        <path d="M19 12l-4 4-4-4"/>
                    </svg>
                    <span><?= __('إعادة تعيين') ?></span>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Properties Table -->
<div class="table-responsive" role="region" aria-label="<?= __('جدول العقارات') ?>" tabindex="0">
    <?php if (!empty($properties)): ?>
    <table class="admin-table" aria-describedby="properties-table-desc">
        <caption id="properties-table-desc" class="visually-hidden"><?= sprintf(__('قائمة العقارات - %d عقار من إجمالي %d'), count($properties), $pagination['total_count']) ?></caption>
        <thead>
            <tr>
                <th scope="col"><?= __('الصورة') ?></th>
                <th scope="col"><?= __('العنوان') ?></th>
                <th scope="col"><?= __('النوع') ?></th>
                <th scope="col"><?= __('المعاملة') ?></th>
                <th scope="col"><?= __('المدينة') ?></th>
                <th scope="col"><?= __('السعر') ?></th>
                <th scope="col"><?= __('غرف') ?></th>
                <th scope="col"><?= __('حمامات') ?></th>
                <th scope="col"><?= __('مساحة') ?></th>
                <th scope="col"><?= __('الحالة') ?></th>
                <th scope="col"><?= __('مميز') ?></th>
                <th scope="col"><?= __('الإجراءات') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($properties as $property): ?>
            <tr data-id="<?= $property['id'] ?>">
                <td>
                    <div class="property-thumb">
                        <?php if (!empty($property['main_image'])): ?>
                        <img src="<?= upload_asset($property['main_image']) ?>" alt="" loading="lazy" width="60" height="45">
                        <?php else: ?>
                        <div class="thumb-placeholder">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                        </div>
                        <?php endif; ?>
                    </div>
                </td>
                <td>
                    <div class="property-title-cell">
                        <a href="<?= url("property.php?id={$property['id']}") ?>" target="_blank" class="title-link">
                            <?= e(truncate($property['title'], 50)) ?>
                        </a>
                        <span class="property-id">#<?= $property['id'] ?></span>
                    </div>
                </td>
                <td><span class="badge badge-type"><?= e($property['type']) ?></span></td>
                <td>
                    <span class="badge badge-<?= $property['transaction_type'] === 'بيع' ? 'sale' : 'rent' ?>">
                        <?= e($property['transaction_type']) ?>
                    </span>
                </td>
                <td><?= e($property['city']) ?></td>
                <td class="price-cell"><?= format_price((float)$property['price']) ?></td>
                <td><?= $property['bedrooms'] > 0 ? $property['bedrooms'] : '—' ?></td>
                <td><?= $property['bathrooms'] > 0 ? $property['bathrooms'] : '—' ?></td>
                <td><?= $property['area'] > 0 ? format_number($property['area']) . ' م²' : '—' ?></td>
                <td>
                    <span class="status-badge status-<?= $property['status'] ?>">
                        <?php
                        $statusLabels = [
                            'active' => __('نشط'),
                            'inactive' => __('غير نشط'),
                            'sold' => __('مباع'),
                            'rented' => __('مؤجر'),
                        ];
                        echo $statusLabels[$property['status']] ?? $property['status'];
                        ?>
                    </span>
                    <button type="button"
                            class="btn-icon btn-toggle-status"
                            data-id="<?= $property['id'] ?>"
                            aria-label="<?= __('تغيير حالة العقار') ?>"
                            title="<?= __('تغيير حالة العقار') ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                            <path d="M2 17l10 5 10-5"/>
                            <path d="M2 12l10 5 10-5"/>
                        </svg>
                    </button>
                    <select class="form-select status-select" style="display: none;" data-id="<?= $property['id'] ?>">
                        <option value="active" <?= $property['status'] === 'active' ? 'selected' : '' ?>><?= __('نشط') ?></option>
                        <option value="inactive" <?= $property['status'] === 'inactive' ? 'selected' : '' ?>><?= __('غير نشط') ?></option>
                        <option value="sold" <?= $property['status'] === 'sold' ? 'selected' : '' ?>><?= __('مباع') ?></option>
                        <option value="rented" <?= $property['status'] === 'rented' ? 'selected' : '' ?>><?= __('مؤجر') ?></option>
                    </select>
                </td>
                <td>
                    <button type="button"
                            class="btn-icon btn-toggle-featured <?= $property['featured'] ? 'active' : '' ?>"
                            data-id="<?= $property['id'] ?>"
                            data-featured="<?= $property['featured'] ? '1' : '0' ?>"
                            aria-label="<?= $property['featured'] ? __('إلغاء التفعيل كمميز') : __('تفعيل كمميز') ?>"
                            title="<?= $property['featured'] ? __('إلغاء التفعيل كمميز') : __('تفعيل كمميز') ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="<?= $property['featured'] ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                        </svg>
                    </button>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="<?= url("property.php?id={$property['id']}") ?>" class="btn-icon btn-view" target="_blank" aria-label="<?= __('عرض') ?>" title="<?= __('عرض') ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </a>
                        <a href="<?= url("admin/property-form.php?id={$property['id']}") ?>" class="btn-icon btn-edit" aria-label="<?= __('تعديل') ?>" title="<?= __('تعديل') ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </a>
                        <button type="button"
                                class="btn-icon btn-delete btn-delete-property"
                                data-id="<?= $property['id'] ?>"
                                data-title="<?= e($property['title']) ?>"
                                aria-label="<?= __('حذف') ?>"
                                title="<?= __('حذف') ?>">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            <polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        <h3><?= __('لا توجد عقارات') ?></h3>
        <p><?= __('ابدأ بإضافة أول عقار') ?></p>
        <a href="<?= url('admin/property-form.php') ?>" class="btn btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            <span><?= __('إضافة عقار') ?></span>
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if (($pagination['total_pages'] ?? 1) > 1): ?>
<nav class="pagination" aria-label="<?= __('ترقيم الصفحات') ?>">
    <ul class="pagination-list">
        <?php
        $currentPage = $pagination['current_page'];
        $totalPages = $pagination['total_pages'];
        $baseUrl = url('admin/properties.php');
        $queryParams = $_GET;
        unset($queryParams['page']);

        $buildUrl = function($page) use ($baseUrl, $queryParams) {
            $params = $queryParams;
            $params['page'] = $page;
            return $baseUrl . '?' . http_build_query($params);
        };
        ?>

        <!-- First -->
        <?php if ($currentPage > 1): ?>
        <li><a href="<?= $buildUrl(1) ?>" class="pagination-link" aria-label="<?= __('الصفحة الأولى') ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="11 17 6 12 11 7"/><polyline points="17 17 12 12 17 7"/></svg></a></li>
        <li><a href="<?= $buildUrl($currentPage - 1) ?>" class="pagination-link" aria-label="<?= __('السابق') ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg></a></li>
        <?php endif; ?>

        <!-- Page numbers -->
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

        <!-- Last -->
        <?php if ($currentPage < $totalPages): ?>
        <li><a href="<?= $buildUrl($currentPage + 1) ?>" class="pagination-link" aria-label="<?= __('التالي') ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg></a></li>
        <li><a href="<?= $buildUrl($totalPages) ?>" class="pagination-link" aria-label="<?= __('الصفحة الأخيرة') ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="13 17 18 12 13 7"/><polyline points="19 17 24 12 19 7"/></svg></a></li>
        <?php endif; ?>
    </ul>

    <div class="pagination-info">
        <?= sprintf(__('عرض %d إلى %d من %d عقار'),
            $pagination['offset'] + 1,
            min($pagination['offset'] + $pagination['per_page'], $pagination['total_count']),
            $pagination['total_count']
        ) ?>
    </div>
</nav>
<?php endif; ?>

<!-- Delete Confirmation Modal -->
<div class="modal" id="delete-modal" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title" hidden>
    <div class="modal-overlay" data-modal-close></div>
    <div class="modal-content modal-sm">
        <div class="modal-header">
            <h2 id="delete-modal-title"><?= __('تأكيد الحذف') ?></h2>
        </div>
        <div class="modal-body">
            <p id="delete-modal-message"></p>
            <p class="delete-warning"><?= __('هذا الإجراء لا يمكن التراجع عنه. سيتم حذف العقار وجميع صوره نهائياً.') ?></p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" data-modal-close><?= __('إلغاء') ?></button>
            <button type="button" class="btn btn-danger" id="confirm-delete-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                </svg>
                <span><?= __('حذف') ?></span>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle featured
    document.querySelectorAll('.btn-toggle-featured').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const currentFeatured = this.dataset.featured === '1';
            const newFeatured = currentFeatured ? '0' : '1';

            fetch('<?= url('admin/api/toggle-featured.php') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= $csrfToken ?>'
                },
                body: JSON.stringify({ id: parseInt(id), featured: newFeatured })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.dataset.featured = newFeatured;
                    this.classList.toggle('active', newFeatured === '1');
                    this.setAttribute('aria-label', newFeatured === '1' ? 'إلغاء التفعيل كمميز' : 'تفعيل كمميز');
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(() => showToast('<?= __('حدث خطأ في الاتصال') ?>', 'error'));
        });
    });

    // Toggle status
    document.querySelectorAll('.btn-toggle-status').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const statusSelect = document.querySelector(`.status-select[data-id="${id}"]`);
            if (!statusSelect) return;

            statusSelect.style.display = 'inline-block';
            btn.style.display = 'none';
            statusSelect.focus();
        });
    });

    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const id = this.dataset.id;
            const newStatus = this.value;
            const btn = document.querySelector(`.btn-toggle-status[data-id="${id}"]`);
            const badge = document.getElementById(`status-badge-${id}`);

            fetch('<?= url('admin/api/toggle-status.php') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= $csrfToken ?>'
                },
                body: JSON.stringify({ id: parseInt(id), status: newStatus })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.style.display = 'none';
                    btn.style.display = 'inline-flex';
                    if (badge) {
                        badge.className = 'status-badge status-' + newStatus;
                        badge.textContent = data.statusLabel;
                    }
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(() => {
                showToast('<?= __('حدث خطأ في الاتصال') ?>', 'error');
                this.style.display = 'none';
                btn.style.display = 'inline-flex';
            });
        });

        select.addEventListener('blur', function() {
            this.style.display = 'none';
            const btn = document.querySelector(`.btn-toggle-status[data-id="${this.dataset.id}"]`);
            if (btn) btn.style.display = 'inline-flex';
        });
    });

    // Delete property
    let deleteId = null;
    const deleteModal = document.getElementById('delete-modal');
    const deleteMessage = document.getElementById('delete-modal-message');
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');

    document.querySelectorAll('.btn-delete-property').forEach(btn => {
        btn.addEventListener('click', function() {
            deleteId = this.dataset.id;
            const title = this.dataset.title;
            deleteMessage.textContent = `<?= __('هل أنت متأكد من حذف العقار: ') ?>${title}?`;
            deleteModal.hidden = false;
            deleteModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        });
    });

    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            if (!deleteId) return;

            fetch('<?= url('admin/api/delete-property.php') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?= $csrfToken ?>'
                },
                body: JSON.stringify({ id: parseInt(deleteId) })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const row = document.querySelector(`tr[data-id="${deleteId}"]`);
                    if (row) row.remove();
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'error');
                }
                closeDeleteModal();
            })
            .catch(() => {
                showToast('<?= __('حدث خطأ في الاتصال') ?>', 'error');
                closeDeleteModal();
            });
        });
    }

    function closeDeleteModal() {
        deleteModal.hidden = true;
        deleteModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        deleteId = null;
    }

    // Close modal on overlay click
    deleteModal?.querySelector('.modal-overlay')?.addEventListener('click', closeDeleteModal);
    deleteModal?.querySelector('[data-modal-close]')?.addEventListener('click', closeDeleteModal);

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

        // Auto remove
        setTimeout(() => {
            toast.classList.add('toast-hiding');
            setTimeout(() => toast.remove(), 300);
        }, 5000);

        // Close button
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
});
</script>