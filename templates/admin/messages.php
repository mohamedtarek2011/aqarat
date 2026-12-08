<?php
/**
 * Admin Messages List - Mini CRM
 */
$page_title = __('رسائل الزوار');
$page_subtitle = __('إدارة رسائل التواصل وطلبات المعاينة');
$page_actions = '
    <a href="' . url('admin/messages.php?export=csv') . '" class="btn btn-secondary">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
            <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
        <span>' . __('تصدير CSV') . '</span>
    </a>
';
?>
<div class="admin-table-container">
    <!-- Filters -->
    <div class="table-filters">
        <form method="GET" class="filters-form filter-form">
            <div class="filter-group">
                <label for="filter-status" class="visually-hidden"><?= __('فلترة حسب الحالة') ?></label>
                <select name="status" id="filter-status" class="form-select" onchange="this.form.submit()">
                    <option value="all" <?= $filters['status'] === 'all' || !isset($filters['status']) ? 'selected' : '' ?>><?= __('جميع الحالات') ?></option>
                    <option value="new" <?= ($filters['status'] ?? '') === 'new' ? 'selected' : '' ?>><?= __('جديد') ?></option>
                    <option value="contacted" <?= ($filters['status'] ?? '') === 'contacted' ? 'selected' : '' ?>><?= __('تم التواصل') ?></option>
                    <option value="viewing" <?= ($filters['status'] ?? '') === 'viewing' ? 'selected' : '' ?>><?= __('معاينة') ?></option>
                    <option value="closed" <?= ($filters['status'] ?? '') === 'closed' ? 'selected' : '' ?>><?= __('تم الإغلاق') ?></option>
                </select>
            </div>
            <div class="filter-group">
                <label for="filter-search" class="visually-hidden"><?= __('بحث') ?></label>
                <input type="search" name="search" id="filter-search" class="form-input" placeholder="<?= __('بحث بالاسم، الإيميل، أو كود العقار...') ?>" value="<?= e($filters['search'] ?? '') ?>">
            </div>
            <div class="filter-group">
                <label for="filter-property" class="visually-hidden"><?= __('فلترة حسب العقار') ?></label>
                <input type="number" name="property_id" id="filter-property" class="form-input" placeholder="<?= __('كود العقار') ?>" value="<?= e($filters['property_id'] ?? '') ?>" min="1">
            </div>
            <div class="filter-group">
                <a href="<?= url('admin/messages.php') ?>" class="btn btn-outline"><?= __('إعادة تعيين') ?></a>
            </div>
        </form>
    </div>

    <!-- Messages Table -->
    <?php if (!empty($messages)): ?>
    <div class="table-responsive">
        <table class="admin-table" role="grid" aria-label="<?= __('رسائل الزوار') ?>">
            <thead>
                <tr>
                    <th scope="col"><?= __('#') ?></th>
                    <th scope="col"><?= __('العميل') ?></th>
                    <th scope="col"><?= __('العقار') ?></th>
                    <th scope="col"><?= __('الرسالة') ?></th>
                    <th scope="col"><?= __('الحالة') ?></th>
                    <th scope="col"><?= __('ملاحظات السيلز') ?></th>
                    <th scope="col"><?= __('التاريخ') ?></th>
                    <th scope="col"><?= __('إجراءات') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $msg): ?>
                <tr data-id="<?= $msg['id'] ?>">
                    <td class="col-id">#<?= (int)$msg['id'] ?></td>
                    <td class="col-client">
                        <div class="client-info">
                            <span class="client-name"><?= e($msg['name']) ?></span>
                            <span class="client-contact">
                                <a href="mailto:<?= e($msg['email']) ?>"><?= e($msg['email']) ?></a>
                                <?php if (!empty($msg['phone'])): ?>
                                <a href="tel:<?= e($msg['phone']) ?>" class="phone-link"><?= e($msg['phone']) ?></a>
                                <?php endif; ?>
                            </span>
                        </div>
                    </td>
                    <td class="col-property">
                        <?php if (!empty($msg['property_id'])): ?>
                        <a href="<?= url('property.php?id=' . $msg['property_id']) ?>" target="_blank" class="property-link" title="<?= __('فتح صفحة العقار') ?>">
                            <span class="property-badge">#<?= (int)$msg['property_id'] ?></span>
                            <?php if (!empty($msg['property_title'])): ?>
                            <span class="property-title"><?= e(truncate($msg['property_title'], 30)) ?></span>
                            <?php endif; ?>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                <polyline points="15 3 21 3 21 9"/>
                                <line x1="10" y1="14" x2="21" y2="3"/>
                            </svg>
                        </a>
                        <?php else: ?>
                        <span class="text-muted"><?= __('بدون عقار') ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="col-message">
                        <div class="message-preview" title="<?= e($msg['message']) ?>">
                            <?= e(truncate($msg['message'], 100)) ?>
                        </div>
                    </td>
                    <td class="col-status">
                        <form method="POST" action="<?= url('admin/messages.php?action=update_status') ?>" class="status-form">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
                            <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                            <select name="status" class="status-select status-<?= $msg['status'] ?>" onchange="this.form.submit()" aria-label="<?= __('تغيير حالة الرسالة') ?>">
                                <option value="new" <?= $msg['status'] === 'new' ? 'selected' : '' ?>><?= __('جديد') ?></option>
                                <option value="contacted" <?= $msg['status'] === 'contacted' ? 'selected' : '' ?>><?= __('تم التواصل') ?></option>
                                <option value="viewing" <?= $msg['status'] === 'viewing' ? 'selected' : '' ?>><?= __('معاينة') ?></option>
                                <option value="closed" <?= $msg['status'] === 'closed' ? 'selected' : '' ?>><?= __('تم الإغلاق') ?></option>
                            </select>
                        </form>
                    </td>
                    <td class="col-notes">
                        <form method="POST" action="<?= url('admin/messages.php?action=update_notes') ?>" class="notes-form">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
                            <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                            <textarea name="notes" class="notes-textarea" placeholder="<?= __('أضف ملاحظة...') ?>" aria-label="<?= __('ملاحظات السيلز') ?>"><?= e($msg['notes'] ?? '') ?></textarea>
                            <button type="submit" class="btn btn-icon btn-save-notes" aria-label="<?= __('حفظ الملاحظة') ?>">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/>
                                    <polyline points="7 3 7 8 15 8"/>
                                </svg>
                            </button>
                        </form>
                    </td>
                    <td class="col-date">
                        <time datetime="<?= $msg['created_at'] ?>"><?= e(date('Y-m-d H:i', strtotime($msg['created_at']))) ?></time>
                    </td>
                    <td class="col-actions">
                        <div class="actions-dropdown">
                            <button class="btn btn-icon actions-trigger" aria-expanded="false" aria-haspopup="true" aria-label="<?= __('إجراءات') ?>">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="1"/>
                                    <circle cx="19" cy="12" r="1"/>
                                    <circle cx="5" cy="12" r="1"/>
                                </svg>
                            </button>
                            <div class="actions-menu" role="menu">
                                <form method="POST" action="<?= url('admin/messages.php?action=toggle_read') ?>">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
                                    <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                                    <button type="submit" class="actions-item" role="menuitem">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M23 12l-2.44-2.44a6 6 0 0 0-8.49-8.49L5 10a8 8 0 0 0 0 11.31l5.5 5.5A6 6 0 0 0 19.5 18.5"/>
                                        </svg>
                                        <span><?= $msg['is_read'] ? __('تعليم كغير مقروء') : __('تعليم كمقروء') ?></span>
                                    </button>
                                </form>
                                <form method="POST" action="<?= url('admin/messages.php?action=delete') ?>" onsubmit="return confirm('<?= __('تأكيد حذف هذه الرسالة؟') ?>')">
                                    <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
                                    <input type="hidden" name="message_id" value="<?= (int)$msg['id'] ?>">
                                    <button type="submit" class="actions-item actions-item-danger" role="menuitem">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg>
                                        <span><?= __('حذف') ?></span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
    <nav class="pagination" aria-label="<?= __('ترقيم الصفحات') ?>">
        <ul class="pagination-list">
            <?php if (($pagination['current_page'] ?? 1) > 1): ?>
            <li>
                <a href="<?= url('admin/messages.php?' . http_build_query(array_merge($filters, ['page' => ($pagination['current_page'] ?? 1) - 1]))) ?>" class="pagination-link" aria-label="<?= __('السابق') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                </a>
            </li>
            <?php endif; ?>

            <?php
            $currentPage = $pagination['current_page'] ?? 1;
            $totalPages = $pagination['total_pages'] ?? 1;
            $start = max(1, $currentPage - 2);
            $end = min($totalPages, $currentPage + 2);
            for ($i = $start; $i <= $end; $i++): ?>
            <li>
                <a href="<?= url('admin/messages.php?' . http_build_query(array_merge($filters, ['page' => $i]))) ?>" class="pagination-link <?= $i === $currentPage ? 'active' : '' ?>" aria-current="<?= $i === $currentPage ? 'page' : 'false' ?>">
                    <?= $i ?>
                </a>
            </li>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
            <li>
                <a href="<?= url('admin/messages.php?' . http_build_query(array_merge($filters, ['page' => $currentPage + 1]))) ?>" class="pagination-link" aria-label="<?= __('التالي') ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    <?php endif; ?>

    <?php else: ?>
    <div class="empty-state">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
        <h3><?= __('لا توجد رسائل') ?></h3>
        <p><?= __('لم يتم استلام أي رسائل بعد') ?></p>
    </div>
    <?php endif; ?>
</div>