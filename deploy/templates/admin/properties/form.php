<?php
/**
 * Admin Property Form View (Create/Edit)
 */
$locale = app_locale();
$dir = dir_attr();
$property = $data['property'] ?? null;
$isEdit = $data['isEdit'] ?? false;
$propertyTypes = $data['propertyTypes'] ?? [];
$cities = $data['cities'] ?? [];
$transactionTypes = $data['transactionTypes'] ?? [];
$finishingTypes = $data['finishingTypes'] ?? [];
$csrfToken = $data['csrf_token'] ?? csrf_token();
?>
<form action="<?= url('admin/property-form.php' . ($isEdit ? '?id=' . $property['id'] : '')) ?>" method="POST" class="admin-form" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="<?= $isEdit ? 'PUT' : 'POST' ?>">

    <!-- Basic Information -->
    <section class="form-section" aria-labelledby="basic-info-title">
        <h2 id="basic-info-title" class="section-title"><?= __('معلومات أساسية') ?></h2>

        <div class="form-row">
            <div class="form-group">
                <label for="type"><?= __('نوع العقار') ?> <span class="required" aria-hidden="true">*</span></label>
                <select name="type" id="type" class="form-select" required>
                    <option value=""><?= __('اختر النوع') ?></option>
                    <?php foreach ($propertyTypes as $type): ?>
                    <option value="<?= e($type) ?>" <?= ($property['type'] ?? old('type')) === $type ? 'selected' : '' ?>><?= e($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="transaction_type"><?= __('نوع المعاملة') ?> <span class="required" aria-hidden="true">*</span></label>
                <select name="transaction_type" id="transaction_type" class="form-select" required>
                    <option value=""><?= __('اختر نوع المعاملة') ?></option>
                    <?php foreach ($transactionTypes as $trans): ?>
                    <option value="<?= e($trans) ?>" <?= ($property['transaction_type'] ?? old('transaction_type')) === $trans ? 'selected' : '' ?>><?= e($trans) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="title"><?= __('العنوان') ?> <span class="required" aria-hidden="true">*</span></label>
            <input type="text" name="title" id="title" class="form-input" value="<?= e($property['title'] ?? old('title')) ?>" required maxlength="255" placeholder="<?= __('مثال: شقة فاخرة في الزمالك بإطلالة نيل') ?>" aria-describedby="title-help">
            <span id="title-help" class="form-help"><?= __('عنوان جذاب وواضح للعقار') ?></span>
        </div>

        <div class="form-group">
            <label for="description"><?= __('الوصف') ?></label>
            <textarea name="description" id="description" class="form-textarea" rows="5" placeholder="<?= __('اكتب وصفاً مفصلاً للعقار...') ?>" aria-describedby="description-help"><?= e($property['description'] ?? old('description')) ?></textarea>
            <span id="description-help" class="form-help"><?= __('وصف تفصيلي للمميزات، المرافق، والموقع') ?></span>
        </div>
    </section>

    <!-- Details -->
    <section class="form-section" aria-labelledby="details-title">
        <h2 id="details-title" class="section-title"><?= __('التفاصيل') ?></h2>

        <div class="form-row">
            <div class="form-group">
                <label for="price"><?= __('السعر') ?> <span class="required" aria-hidden="true">*</span></label>
                <div class="input-wrapper">
                    <span class="input-prefix"><?= setting('currency_symbol', 'ج.م') ?></span>
                    <input type="number" name="price" id="price" class="form-input" step="1000" min="0" value="<?= e($property['price'] ?? old('price')) ?>" required aria-describedby="price-help">
                </div>
                <span id="price-help" class="form-help"><?= __('السعر بالعملة المحلية') ?></span>
            </div>

            <div class="form-group">
                <label for="currency"><?= __('العملة') ?></label>
                <select name="currency" id="currency" class="form-select">
                    <option value="EGP" <?= ($property['currency'] ?? old('currency') ?? 'EGP') === 'EGP' ? 'selected' : '' ?>>EGP - <?= __('جنيه مصري') ?></option>
                    <option value="USD" <?= ($property['currency'] ?? old('currency')) === 'USD' ? 'selected' : '' ?>>USD - <?= __('دولار أمريكي') ?></option>
                    <option value="EUR" <?= ($property['currency'] ?? old('currency')) === 'EUR' ? 'selected' : '' ?>>EUR - <?= __('يورو') ?></option>
                    <option value="SAR" <?= ($property['currency'] ?? old('currency')) === 'SAR' ? 'selected' : '' ?>>SAR - <?= __('ريال سعودي') ?></option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="city"><?= __('المدينة') ?> <span class="required" aria-hidden="true">*</span></label>
                <select name="city" id="city" class="form-select" required>
                    <option value=""><?= __('اختر المدينة') ?></option>
                    <?php foreach ($cities as $city): ?>
                    <option value="<?= e($city) ?>" <?= ($property['city'] ?? old('city')) === $city ? 'selected' : '' ?>><?= e($city) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="area"><?= __('المساحة (م²)') ?> <span class="required" aria-hidden="true">*</span></label>
                <input type="number" name="area" id="area" class="form-input" step="0.5" min="0" value="<?= e($property['area'] ?? old('area')) ?>" required placeholder="<?= __('مثال: 150') ?>" aria-describedby="area-help">
                <span id="area-help" class="form-help"><?= __('المساحة الإجمالية بالمتر المربع') ?></span>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="bedrooms"><?= __('غرف النوم') ?></label>
                <input type="number" name="bedrooms" id="bedrooms" class="form-input" min="0" max="20" value="<?= e($property['bedrooms'] ?? old('bedrooms') ?? 0) ?>" aria-describedby="bedrooms-help">
                <span id="bedrooms-help" class="form-help"><?= __('عدد غرف النوم') ?></span>
            </div>

            <div class="form-group">
                <label for="bathrooms"><?= __('الحمامات') ?></label>
                <input type="number" name="bathrooms" id="bathrooms" class="form-input" min="0" max="20" value="<?= e($property['bathrooms'] ?? old('bathrooms') ?? 0) ?>" aria-describedby="bathrooms-help">
                <span id="bathrooms-help" class="form-help"><?= __('عدد الحمامات') ?></span>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="floor"><?= __('الدور') ?></label>
                <input type="text" name="floor" id="floor" class="form-input" value="<?= e($property['floor'] ?? old('floor')) ?>" maxlength="50" placeholder="<?= __('مثال: الدور 3، أرضي، رووف') ?>" aria-describedby="floor-help">
                <span id="floor-help" class="form-help"><?= __('رقم الدور أو وصفه (أرضي، أول، رووف، إلخ)') ?></span>
            </div>

            <div class="form-group">
                <label for="finishing"><?= __('التشطيب') ?></label>
                <select name="finishing" id="finishing" class="form-select">
                    <option value=""><?= __('اختر نوع التشطيب') ?></option>
                    <?php foreach ($finishingTypes as $finish): ?>
                    <option value="<?= e($finish) ?>" <?= ($property['finishing'] ?? old('finishing')) === $finish ? 'selected' : '' ?>><?= e($finish) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </section>

    <!-- Images -->
    <section class="form-section" aria-labelledby="images-title">
        <h2 id="images-title" class="section-title"><?= __('الصور') ?></h2>

        <div class="form-group">
            <label for="images" class="form-label">
                <?= __('رفع الصور') ?>
                <span class="required" aria-hidden="true">*</span>
            </label>
            <div class="drop-zone" id="drop-zone" role="button" tabindex="0" aria-label="<?= __('منطقة رفع الصور - اسحب الصور هنا أو اضغط للاختيار') ?>">
                <input type="file" name="images[]" id="images" class="file-input" multiple accept="image/jpeg,image/png,image/webp" data-max-size="5242880" data-max-files="20" aria-describedby="images-help">
                <div class="drop-zone-content">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    <p><?= __('اسحب الصور هنا أو اضغط للاختيار') ?></p>
                    <span class="drop-zone-hint"><?= __('الحد الأقصى: 20 صورة، 5 ميجابايت لكل صورة') ?></span>
                    <span class="drop-zone-types"><?= __('الأنواع المسموحة: JPG, PNG, WebP') ?></span>
                </div>
            </div>
            <span id="images-help" class="form-help"><?= __('الصورة الأولى ستكون الصورة الرئيسية للعقار') ?></span>

            <!-- Image Previews -->
            <div class="image-previews" id="image-previews" role="list" aria-label="<?= __('معاينة الصور المرفوعة') ?>">
                <?php if (!empty($property['images'])): ?>
                    <?php foreach ($property['images'] as $index => $image): ?>
                    <div class="image-preview" data-filename="<?= e($image) ?>" role="listitem">
                        <img src="<?= upload_asset($image) ?>" alt="<?= __('معاينة الصورة') . ' ' . ($index + 1) ?>" loading="lazy">
                        <?php if ($index === 0): ?>
                        <span class="main-badge"><?= __('رئيسية') ?></span>
                        <?php endif; ?>
                        <button type="button" class="remove-image" data-filename="<?= e($image) ?>" aria-label="<?= sprintf(__('حذف الصورة %d'), $index + 1) ?>">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="18" y1="6" x2="6" y2="18"/>
                                <line x1="6" y1="6" x2="18" y2="18"/>
                            </svg>
                        </button>
                        <input type="hidden" name="existing_images[]" value="<?= e($image) ?>">
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Upload Progress -->
            <div class="upload-progress" id="upload-progress" hidden>
                <div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" aria-label="<?= __('تقدم الرفع') ?>">
                    <div class="progress-fill" style="width: 0%"></div>
                </div>
                <span class="progress-text"><?= __('جاري الرفع...') ?></span>
            </div>
        </div>
    </section>

    <!-- Status & Featured -->
    <section class="form-section" aria-labelledby="status-title">
        <h2 id="status-title" class="section-title"><?= __('الحالة والمميزات') ?></h2>

        <div class="form-row">
            <div class="form-group">
                <label for="status"><?= __('الحالة') ?> <span class="required" aria-hidden="true">*</span></label>
                <select name="status" id="status" class="form-select" required>
                    <option value="active" <?= ($property['status'] ?? old('status') ?? 'active') === 'active' ? 'selected' : '' ?>><?= __('نشط (معروض)') ?></option>
                    <option value="inactive" <?= ($property['status'] ?? old('status')) === 'inactive' ? 'selected' : '' ?>><?= __('غير نشط (مخفي)') ?></option>
                    <option value="sold" <?= ($property['status'] ?? old('status')) === 'sold' ? 'selected' : '' ?>><?= __('مباع') ?></option>
                    <option value="rented" <?= ($property['status'] ?? old('status')) === 'rented' ? 'selected' : '' ?>><?= __('مؤجر') ?></option>
                </select>
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" name="featured" id="featured" class="form-checkbox" value="1" <?= ($property['featured'] ?? old('featured')) ? 'checked' : '' ?>>
                <label for="featured"><?= __('عقار مميز (يظهر في الرئيسية)') ?></label>
            </div>
        </div>
    </section>

    <!-- SEO (Optional) -->
    <section class="form-section" aria-labelledby="seo-title">
        <h2 id="seo-title" class="section-title"><?= __('تحسين محركات البحث (اختياري)') ?></h2>

        <div class="form-group">
            <label for="meta_title"><?= __('عنوان الميتا') ?></label>
            <input type="text" name="meta_title" id="meta_title" class="form-input" value="<?= e($property['meta_title'] ?? old('meta_title')) ?>" maxlength="255" placeholder="<?= __('عنوان صفحة المتصفح (اختياري)') ?>" aria-describedby="meta-title-help">
            <span id="meta-title-help" class="form-help"><?= __('يظهر في تبويب المتصفح ونتائج البحث. الحد الأقصى 60 حرفاً.') ?></span>
        </div>

        <div class="form-group">
            <label for="meta_description"><?= __('وصف الميتا') ?></label>
            <textarea name="meta_description" id="meta_description" class="form-textarea" rows="3" maxlength="500" placeholder="<?= __('وصف للظهور في نتائج البحث (اختياري)') ?>" aria-describedby="meta-desc-help"><?= e($property['meta_description'] ?? old('meta_description')) ?></textarea>
            <span id="meta-desc-help" class="form-help"><?= __('يظهر في نتائج البحث. الحد الأقصى 160 حرفاً.') ?></span>
        </div>
    </section>

    <!-- Submit Actions -->
    <div class="form-actions">
        <a href="<?= url('admin/properties.php') ?>" class="btn btn-outline">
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
            <span><?= $isEdit ? __('تحديث العقار') : __('حفظ العقار') ?></span>
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('images');
    const previewsContainer = document.getElementById('image-previews');
    const progressContainer = document.getElementById('upload-progress');
    const progressFill = progressContainer?.querySelector('.progress-fill');
    const progressText = progressContainer?.querySelector('.progress-text');
    const csrfToken = '<?= $csrfToken ?>';
    const propertyId = <?= $isEdit ? (int)$property['id'] : 'null' ?>;

    // Click to select files
    dropZone?.addEventListener('click', () => fileInput?.click());
    dropZone?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            fileInput?.click();
        }
    });

    // Drag and drop
    ['dragenter', 'dragover'].forEach(event => {
        dropZone?.addEventListener(event, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.add('drag-over');
        });
    });

    ['dragleave', 'drop'].forEach(event => {
        dropZone?.addEventListener(event, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.remove('drag-over');
        });
    });

    dropZone?.addEventListener('drop', (e) => {
        const files = e.dataTransfer.files;
        if (files.length) handleFiles(files);
    });

    fileInput?.addEventListener('change', (e) => {
        if (e.target.files.length) handleFiles(e.target.files);
    });

    function handleFiles(files) {
        const validFiles = [];
        const maxSize = 5242880; // 5MB
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        const maxFiles = 20;

        // Check existing images count
        const existingCount = previewsContainer?.querySelectorAll('.image-preview').length || 0;

        for (let i = 0; i < files.length; i++) {
            const file = files[i];

            // Check file type
            if (!allowedTypes.includes(file.type)) {
                showToast(`نوع الملف غير مدعوم: ${file.name}. مسموح: JPG, PNG, WebP`, 'error');
                continue;
            }

            // Check file size
            if (file.size > maxSize) {
                showToast(`حجم الملف كبير جداً: ${file.name}. الحد الأقصى 5 ميجابايت`, 'error');
                continue;
            }

            // Check total files limit
            if (validFiles.length + existingCount >= maxFiles) {
                showToast(`تم الوصول للحد الأقصى للصور (${maxFiles})`, 'error');
                break;
            }

            validFiles.push(file);
        }

        if (validFiles.length === 0) return;

        // Show progress
        progressContainer.hidden = false;
        progressFill.style.width = '0%';
        progressText.textContent = 'جاري الرفع...';

        // Upload files
        uploadFiles(validFiles);
    }

    async function uploadFiles(files) {
        const formData = new FormData();
        files.forEach(file => formData.append('images[]', file));
        formData.append('_token', csrfToken);
        if (propertyId) formData.append('property_id', propertyId);

        try {
            // Simulate progress
            let progress = 0;
            const progressInterval = setInterval(() => {
                progress += 10;
                if (progress >= 90) clearInterval(progressInterval);
                progressFill.style.width = `${progress}%`;
                progressText.textContent = `جاري الرفع... ${progress}%`;
            }, 100);

            const response = await fetch('<?= url('api/upload-images.php') ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-Token': csrfToken
                }
            });

            clearInterval(progressInterval);
            progressFill.style.width = '100%';
            progressText.textContent = 'اكتمل الرفع';

            const data = await response.json();

            if (data.success && data.data?.uploaded) {
                data.data.uploaded.forEach((item, index) => {
                    addImagePreview(item.filename, item.url, index === 0 && existingCount === 0);
                });
                showToast(data.message || 'تم رفع الصور بنجاح', 'success');
            } else {
                showToast(data.message || 'فشل رفع الصور', 'error');
            }

            // Reset
            setTimeout(() => {
                progressContainer.hidden = true;
                fileInput.value = '';
            }, 1000);

        } catch (error) {
            clearInterval(progressInterval);
            progressContainer.hidden = true;
            showToast('حدث خطأ في الاتصال بالخادم', 'error');
        }
    }

    function addImagePreview(filename, url, isMain = false) {
        const index = (previewsContainer?.querySelectorAll('.image-preview').length || 0);

        const div = document.createElement('div');
        div.className = 'image-preview';
        div.dataset.filename = filename;
        div.innerHTML = `
            <img src="${url}" alt="معاينة الصورة ${index + 1}" loading="lazy">
            ${isMain ? '<span class="main-badge">رئيسية</span>' : ''}
            <button type="button" class="remove-image" data-filename="${filename}" aria-label="حذف الصورة ${index + 1}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <input type="hidden" name="existing_images[]" value="${filename}">
        `;
        previewsContainer?.appendChild(div);

        // Bind remove event
        div.querySelector('.remove-image')?.addEventListener('click', function(e) {
            e.stopPropagation();
            removeImage(this.dataset.filename, div);
        });
    }

    // Bind existing remove buttons
    document.querySelectorAll('.image-preview .remove-image').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const preview = this.closest('.image-preview');
            removeImage(this.dataset.filename, preview);
        });
    });

    async function removeImage(filename, previewElement) {
        if (!confirm('<?= __('هل أنت متأكد من حذف هذه الصورة؟') ?>')) return;

        try {
            const response = await fetch('<?= url('api/delete-image.php') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },
                body: JSON.stringify({ filename })
            });

            const data = await response.json();
            if (data.success) {
                previewElement.remove();
                showToast('تم حذف الصورة', 'success');
            } else {
                showToast(data.message || 'فشل حذف الصورة', 'error');
            }
        } catch {
            showToast('حدث خطأ في الاتصال', 'error');
        }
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
});
</script>