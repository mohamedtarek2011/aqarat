/* ========================================
   Aqarat Real Estate - Frontend JavaScript
   ======================================== */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initMobileMenu();
    initBackToTop();
    initWhatsAppTooltip();
    initSearchForm();
    initLanguageSwitcher();
    initPropertyCards();
    initToasts();
    initNavbarScroll();
    initFilters();
    initToastContainer();
});

// ==========================================
// Mobile Menu
// ==========================================
function initMobileMenu() {
    const toggle = document.getElementById('mobile-menu-toggle');
    const menu = document.getElementById('mobile-menu');
    const overlay = document.createElement('div');
    overlay.className = 'mobile-overlay';
    document.body.appendChild(overlay);

    if (!toggle || !menu) return;

    let isOpen = false;

    function toggleMenu() {
        isOpen = !isOpen;
        toggle.setAttribute('aria-expanded', isOpen);
        menu.hidden = !isOpen;
        overlay.hidden = !isOpen;
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }

    toggle.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', () => {
        isOpen = false;
        toggle.setAttribute('aria-expanded', 'false');
        menu.hidden = true;
        overlay.hidden = true;
        document.body.style.overflow = '';
    });

    // Close on escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isOpen) {
            toggleMenu();
        }
    });
}

// ==========================================
// Back to Top Button
// ==========================================
function initBackToTop() {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            btn.classList.add('show');
        } else {
            btn.classList.remove('show');
        }
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// ==========================================
// WhatsApp Tooltip
// ==========================================
function initWhatsAppTooltip() {
    const btn = document.querySelector('.whatsapp-float');
    const tooltip = document.querySelector('.whatsapp-tooltip');
    if (!btn || !tooltip) return;

    btn.addEventListener('mouseenter', () => {
        tooltip.style.opacity = '1';
        tooltip.style.visibility = 'visible';
    });
    btn.addEventListener('mouseleave', () => {
        tooltip.style.opacity = '0';
        tooltip.style.visibility = 'hidden';
    });
}

// ==========================================
// Search Form Enhancement
// ==========================================
function initSearchForm() {
    const form = document.querySelector('.search-form, .hero-search');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        const searchInput = this.querySelector('input[name="search"]');
        if (searchInput && searchInput.value.trim() === '') {
            searchInput.removeAttribute('name');
        }
    });

    // Clear search on reset
    const resetBtn = form.querySelector('button[type="reset"], .btn-reset');
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            const inputs = form.querySelectorAll('input, select');
            inputs.forEach(input => {
                if (input.type === 'select-one') input.selectedIndex = 0;
                else input.value = '';
            });
        });
    }
}

// ==========================================
// Language Switcher (Preserve Query Params)
// ==========================================
function initLanguageSwitcher() {
    const langButtons = document.querySelectorAll('.lang-btn, .mobile-lang-btn, .footer-lang-link, .topbar-lang-btn');
    langButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (!href) return;

            // Preserve current page and query params except lang
            const url = new URL(window.location.origin + href);
            const currentParams = new URLSearchParams(window.location.search);
            currentParams.delete('lang');
            const newLang = url.searchParams.get('lang');
            currentParams.set('lang', newLang);

            // Build final URL
            const path = window.location.pathname;
            const query = currentParams.toString();
            window.location.href = query ? `${path}?${query}` : path;
        });
    });
}

// ==========================================
// Property Card Interactions
// ==========================================
function initPropertyCards() {
    const cards = document.querySelectorAll('.property-card');
    cards.forEach(card => {
        // Add keyboard accessibility to card links
        const link = card.querySelector('a[href]');
        if (link) {
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    link.click();
                }
            });
            card.setAttribute('tabindex', '0');
            card.setAttribute('role', 'button');
            card.setAttribute('aria-label', link.textContent.trim() || 'عرض تفاصيل العقار');
        }
    });

    // Track view for property detail pages
    const propertyId = document.body.dataset.propertyId;
    if (propertyId) {
        trackView(propertyId);
    }
}

function trackView(propertyId) {
    // Debounce to avoid multiple tracking
    let tracked = false;
    setTimeout(() => {
        if (tracked) return;
        tracked = true;

        fetch(`/api/track-view.php?id=${propertyId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-Token': window.AqaratConfig?.csrfToken || '',
                'Content-Type': 'application/json'
            },
            credentials: 'same-origin'
        }).catch(() => {}); // Silent fail - non-critical
    }, 1000);
}

// ==========================================
// Navbar Scroll Effect
// ==========================================
function initNavbarScroll() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    let lastScrollY = window.scrollY;
    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        if (currentScrollY > 50 && currentScrollY > lastScrollY) {
            header.style.transform = 'translateY(-100%)';
        } else {
            header.style.transform = 'translateY(0)';
        }
        lastScrollY = currentScrollY;
    }, { passive: true });
}

// ==========================================
// Filters (Properties Page)
// ==========================================
function initFilters() {
    const filterForm = document.querySelector('.filters-form');
    if (!filterForm) return;

    // Auto-submit on change for select filters (optional enhancement)
    const selects = filterForm.querySelectorAll('select');
    selects.forEach(select => {
        select.addEventListener('change', function() {
            // Only auto-submit if not search field
            if (this.name !== 'search') {
                // Debounce
                clearTimeout(this._timeout);
                this._timeout = setTimeout(() => {
                    filterForm.submit();
                }, 300);
            }
        });
    });
}

// ==========================================
// Toast Notifications
// ==========================================
function initToastContainer() {
    // Container is created in layout.php
    // This ensures it exists
    if (!document.getElementById('toast-container')) {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        container.setAttribute('role', 'region');
        container.setAttribute('aria-live', 'polite');
        container.setAttribute('aria-label', window.AqaratConfig?.locale === 'ar' ? 'الإشعارات' : 'Notifications');
        document.body.appendChild(container);
    }
}

function showToast(message, type = 'success', duration = 5000) {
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

    // Auto remove
    setTimeout(() => {
        removeToast(toast);
    }, duration);

    // Close button
    const closeBtn = toast.querySelector('.toast-close');
    if (closeBtn) {
        closeBtn.addEventListener('click', () => removeToast(toast));
    }
}

function removeToast(toast) {
    toast.classList.add('toast-hiding');
    setTimeout(() => toast.remove(), 300);
}

// ==========================================
// Form Validation Helper
// ==========================================
function validateForm(form) {
    let valid = true;
    const requiredFields = form.querySelectorAll('[required]');

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('error');
            valid = false;
        } else {
            field.classList.remove('error');
        }

        // Email validation
        if (field.type === 'email' && field.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(field.value)) {
                field.classList.add('error');
                valid = false;
            }
        }
    });

    return valid;
}

// ==========================================
// Auto-hide Alerts
// ==========================================
function initAutoHideAlerts() {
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

// Initialize auto-hide alerts
initAutoHideAlerts();

// ==========================================
// Export for global use
// ==========================================
window.AqaratFrontend = {
    showToast,
    validateForm,
    trackView
};