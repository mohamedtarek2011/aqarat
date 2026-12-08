/* ========================================
   Aqarat Real Estate - Admin JavaScript
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
    initSidebarToggle();
    initNotificationsDropdown();
    initUserDropdown();
    initModalClose();
    initFlashAutoHide();
    initPropertyTableActions();
    initSettingsTabs();
    initImageUpload();
    initColorInputs();
    initCharacterCounters();
    initFileInputs();
    initConfirmDelete();
    initToastContainer();
});

// ==========================================
// Sidebar Toggle (Mobile)
// ==========================================
function initSidebarToggle() {
    const toggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (!toggle || !sidebar) return;

    let isOpen = false;

    function toggleSidebar() {
        isOpen = !isOpen;
        toggle.setAttribute('aria-expanded', isOpen);
        sidebar.classList.toggle('open', isOpen);
        overlay.classList.toggle('open', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }

    function closeSidebar() {
        isOpen = false;
        toggle.setAttribute('aria-expanded', 'false');
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    toggle.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isOpen) closeSidebar();
    });
}

// ==========================================
// Notifications Dropdown
// ==========================================
function initNotificationsDropdown() {
    const notif = document.querySelector('.topbar-notifications');
    const dropdown = notif ? notif.querySelector('.notification-dropdown') : null;

    if (!notif || !dropdown) return;

    notif.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = dropdown.hidden;
        dropdown.hidden = !isHidden;
        notif.setAttribute('aria-expanded', !isHidden);
    });

    document.addEventListener('click', (e) => {
        if (!notif.contains(e.target)) {
            dropdown.hidden = true;
            notif.setAttribute('aria-expanded', 'false');
        }
    });
}

// ==========================================
// User Dropdown
// ==========================================
function initUserDropdown() {
    const user = document.querySelector('.topbar-user');
    const dropdown = user ? user.querySelector('.user-dropdown') : null;

    if (!user || !dropdown) return;

    user.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = dropdown.hidden;
        dropdown.hidden = !isHidden;
        user.setAttribute('aria-expanded', !isHidden);
    });

    document.addEventListener('click', (e) => {
        if (!user.contains(e.target)) {
            dropdown.hidden = true;
            user.setAttribute('aria-expanded', 'false');
        }
    });
}

// ==========================================
// Modal Close
// ==========================================
function initModalClose() {
    document.querySelectorAll('[data-modal-close]').forEach(btn => {
        btn.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.hidden = true;
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }
        });
    });

    // Close on overlay click
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.hidden = true;
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }
        });
    });

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal:not([hidden])').forEach(modal => {
                modal.hidden = true;
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            });
        }
    });
}

// ==========================================
// Flash Messages Auto Hide
// ==========================================
function initFlashAutoHide() {
    const alerts = document.querySelectorAll('.alert[data-auto-hide]');
    alerts.forEach(alert => {
        const delay = parseInt(alert.dataset.autoHide) || 5000;
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => alert.remove(), 500);
        }, delay);
    });
}

// ==========================================
// Property Table Actions (AJAX)
// ==========================================
function initPropertyTableActions() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    // Toggle Featured
    document.querySelectorAll('.btn-toggle-featured').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const currentFeatured = this.dataset.featured === '1';
            const newFeatured = currentFeatured ? '0' : '1';

            fetch('/admin/api/toggle-featured.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },
                body: JSON.stringify({ id: parseInt(id), featured: newFeatured })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    this.dataset.featured = newFeatured;
                    this.classList.toggle('active', newFeatured === '1');
                    this.setAttribute('aria-label', newFeatured === '1' ? 'إلغاء التفعيل كمميز' : 'تفعيل كمميز');
                    showToast(data.message || 'تم التحديث بنجاح', 'success');
                } else {
                    showToast(data.message || 'حدث خطأ', 'error');
                }
            })
            .catch(() => showToast('حدث خطأ في الاتصال', 'error'));
        });
    });

    // Delete Property
    let deleteId = null;
    const deleteModal = document.getElementById('delete-modal');
    const deleteMessage = document.getElementById('delete-modal-message');
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');

    document.querySelectorAll('.btn-delete-property').forEach(btn => {
        btn.addEventListener('click', function() {
            deleteId = this.dataset.id;
            const title = this.dataset.title;
            if (deleteMessage) deleteMessage.textContent = `هل أنت متأكد من حذف العقار: ${title}؟`;
            if (deleteModal) {
                deleteModal.hidden = false;
                deleteModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
        });
    });

    if (confirmDeleteBtn && deleteModal) {
        confirmDeleteBtn.addEventListener('click', function() {
            if (!deleteId) return;

            fetch('/admin/api/delete-property.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },
                body: JSON.stringify({ id: parseInt(deleteId) })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const row = document.querySelector(`tr[data-id="${deleteId}"]`);
                    if (row) row.remove();
                    showToast(data.message || 'تم حذف العقار بنجاح', 'success');
                } else {
                    showToast(data.message || 'حدث خطأ أثناء الحذف', 'error');
                }
                closeDeleteModal();
            })
            .catch(() => {
                showToast('حدث خطأ في الاتصال', 'error');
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
}

// ==========================================
// Settings Tabs
// ==========================================
function initSettingsTabs() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('aria-controls');

            tabButtons.forEach(b => {
                b.classList.remove('active');
                b.setAttribute('aria-selected', 'false');
            });
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');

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
}

// ==========================================
// Image Upload (Property Form)
// ==========================================
function initImageUpload() {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('images');
    const previewsContainer = document.getElementById('image-previews');
    const progressContainer = document.getElementById('upload-progress');
    const progressFill = progressContainer?.querySelector('.progress-fill');
    const progressText = progressContainer?.querySelector('.progress-text');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    if (!dropZone || !fileInput) return;

    // Click to select
    dropZone.addEventListener('click', () => fileInput.click());
    dropZone.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            fileInput.click();
        }
    });

    // Drag & drop
    ['dragenter', 'dragover'].forEach(evt => {
        dropZone.addEventListener(evt, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.add('drag-over');
        });
    });

    ['dragleave', 'drop'].forEach(evt => {
        dropZone.addEventListener(evt, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropZone.classList.remove('drag-over');
        });
    });

    dropZone.addEventListener('drop', (e) => {
        const files = Array.from(e.dataTransfer.files);
        if (files.length) handleFiles(files);
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) handleFiles(Array.from(e.target.files));
    });

    function handleFiles(files) {
        const validFiles = [];
        const maxSize = 5242880; // 5MB
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        const maxFiles = 20;
        const existingCount = previewsContainer?.querySelectorAll('.image-preview').length || 0;

        for (const file of files) {
            if (!allowedTypes.includes(file.type)) {
                showToast(`نوع الملف غير مدعوم: ${file.name}. مسموح: JPG, PNG, WebP`, 'error');
                continue;
            }
            if (file.size > maxSize) {
                showToast(`حجم الملف كبير جداً: ${file.name}. الحد الأقصى 5 ميجابايت`, 'error');
                continue;
            }
            if (validFiles.length + existingCount >= maxFiles) {
                showToast(`تم الوصول للحد الأقصى للصور (${maxFiles})`, 'error');
                break;
            }
            validFiles.push(file);
        }

        if (validFiles.length === 0) return;

        progressContainer.hidden = false;
        progressFill.style.width = '0%';
        progressText.textContent = 'جاري الرفع...';

        uploadFiles(validFiles);
    }

    async function uploadFiles(files) {
        const formData = new FormData();
        files.forEach(file => formData.append('images[]', file));
        formData.append('_token', csrfToken);

        let progress = 0;
        const interval = setInterval(() => {
            progress += 10;
            if (progress >= 90) clearInterval(interval);
            progressFill.style.width = `${progress}%`;
            progressText.textContent = `جاري الرفع... ${progress}%`;
        }, 100);

        try {
            const response = await fetch('/api/upload-images.php', {
                method: 'POST',
                headers: {
                    'X-CSRF-Token': csrfToken
                },
                body: formData
            });

            clearInterval(interval);
            progressFill.style.width = '100%';
            progressText.textContent = 'اكتمل الرفع';

            const data = await response.json();

            if (data.success && data.data?.uploaded) {
                data.data.uploaded.forEach((item, index) => {
                    addImagePreview(item.filename, item.url, index === 0);
                });
                showToast(data.message || 'تم رفع الصور بنجاح', 'success');
            } else {
                showToast(data.message || 'فشل رفع الصور', 'error');
            }

            setTimeout(() => {
                progressContainer.hidden = true;
                fileInput.value = '';
            }, 1000);

        } catch (error) {
            clearInterval(interval);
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
            <button type="button" class="remove-image" data-filename="${filename}" aria-label="حذف الصورة">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <input type="hidden" name="existing_images[]" value="${filename}">
        `;
        previewsContainer.appendChild(div);

        div.querySelector('.remove-image').addEventListener('click', function(e) {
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
        if (!confirm('هل أنت متأكد من حذف هذه الصورة؟')) return;

        try {
            const response = await fetch('/api/delete-image.php', {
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
}

// ==========================================
// Color Inputs Sync
// ==========================================
function initColorInputs() {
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
}

// ==========================================
// Character Counters
// ==========================================
function initCharacterCounters() {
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
}

// ==========================================
// File Input Display Name
// ==========================================
function initFileInputs() {
    document.querySelectorAll('.file-input').forEach(input => {
        input.addEventListener('change', function() {
            const wrapper = this.closest('.file-upload-wrapper');
            const info = wrapper?.querySelector('.file-upload-info span:last-child');
            if (info && this.files.length > 0) {
                info.textContent = this.files[0].name;
            }
        });
    });
}

// ==========================================
// Confirm Delete (Generic)
// ==========================================
function initConfirmDelete() {
    document.querySelectorAll('[data-confirm-delete]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm(this.dataset.confirmDelete || 'هل أنت متأكد؟')) {
                e.preventDefault();
            }
        });
    });
}

// ==========================================
// Toast Container
// ==========================================
function initToastContainer() {
    if (!document.getElementById('toast-container')) {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        container.setAttribute('role', 'region');
        container.setAttribute('aria-live', 'polite');
        container.setAttribute('aria-label', 'الإشعارات');
        document.body.appendChild(container);
    }
}

// ==========================================
// Show Toast (Global)
// ==========================================
window.showToast = function(message, type = 'success', duration = 5000) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', type === 'error' ? 'assertive' : 'polite');

    const iconHtml = type === 'success'
        ? '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>'
        : '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>';

    toast.innerHTML = `
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            ${iconHtml}
        </svg>
        <span>${message}</span>
        <button class="toast-close" aria-label="إغلاق">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('toast-hiding');
        setTimeout(() => toast.remove(), 300);
    }, duration);

    toast.querySelector('.toast-close')?.addEventListener('click', () => {
        toast.classList.add('toast-hiding');
        setTimeout(() => toast.remove(), 300);
    });
};

// ==========================================
// Export
// ==========================================
window.AdminFrontend = {
    showToast,
    initModalClose
};