<?php
/**
 * Property Detail Template
 * Used by public/property.php?id=
 */
$locale = app_locale();
$dir = dir_attr();
$property = $data['property'] ?? [];
$similarProperties = $data['similarProperties'] ?? [];
$whatsappUrl = $data['whatsappUrl'] ?? '';
$whatsappMessage = $data['whatsappMessage'] ?? '';
?>
<section class="property-detail" aria-labelledby="property-title">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb" aria-label="مسار التنقل">
            <ol>
                <li><a href="<?= url('/') ?>"><?= __('الرئيسية') ?></a></li>
                <li><a href="<?= url('properties.php') ?>"><?= __('العقارات') ?></a></li>
                <li aria-current="page"><?= e(truncate($property['title'] ?? '', 40)) ?></li>
            </ol>
        </nav>

        <div class="property-detail-grid">
            <!-- Main Content -->
            <div class="property-main">
                <!-- Gallery -->
                <div class="property-gallery" aria-label="<?= __('معرض الصور') ?>">
                    <div class="gallery-main">
                        <?php if (!empty($property['images'])): ?>
                        <div class="gallery-slider" role="region" aria-label="<?= __('الصورة الرئيسية') ?>">
                            <?php foreach ($property['images'] as $index => $image): ?>
                            <div class="gallery-slide <?= $index === 0 ? 'active' : '' ?>">
                                <img src="<?= upload_asset($image) ?>" alt="<?= e($property['title']) . ' - الصورة ' . ($index + 1) ?>" loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
                                <?php if ($property['status'] === 'sold'): ?>
                                <div class="sold-badge-overlay">
                                    <span class="sold-badge">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                        <?= __('تم البيع') ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                                <button class="gallery-zoom" aria-label="<?= __('تكبير الصورة') ?>">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <circle cx="11" cy="11" r="8"/>
                                        <path d="M21 21l-4.35-4.35"/>
                                    </svg>
                                </button>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Gallery Thumbnails -->
                        <?php if (count($property['images']) > 1): ?>
                        <div class="gallery-thumbs" aria-label="<?= __('صور مصغرة') ?>">
                            <?php foreach ($property['images'] as $index => $image): ?>
                            <button class="gallery-thumb <?= $index === 0 ? 'active' : '' ?>" aria-label="<?= __('الصورة ') . ($index + 1) ?>" data-index="<?= $index ?>">
                                <img src="<?= upload_asset($image) ?>" alt="" loading="lazy">
                                <span class="thumb-overlay"></span>
                            </button>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                        <?php else: ?>
                        <div class="gallery-placeholder">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                            <p><?= __('لا توجد صور متاحة') ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Property Header -->
                <div class="property-header">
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

                    <h1 id="property-title" class="property-main-title"><?= e($property['title']) ?></h1>

                    <div class="property-meta-bar">
                        <span class="meta-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span><?= e($property['city']) ?></span>
                        </span>
                        <span class="meta-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                            <span><?= e($property['type']) ?></span>
                        </span>
                        <?php if ($property['bedrooms'] > 0): ?>
                        <span class="meta-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                <polyline points="9 22 9 12 15 12 15 22"/>
                            </svg>
                            <span><?= $property['bedrooms'] ?> <?= __('غرفة') ?></span>
                        </span>
                        <?php endif; ?>
                        <?php if ($property['bathrooms'] > 0): ?>
                        <span class="meta-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5C4.683 3 4 3.683 4 4.5V17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5"/>
                                <line x1="2" y1="20" x2="22" y2="20"/>
                            </svg>
                            <span><?= $property['bathrooms'] ?> <?= __('حمام') ?></span>
                        </span>
                        <?php endif; ?>
                        <?php if ($property['area'] > 0): ?>
                        <span class="meta-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M3 21h18"/>
                                <path d="M5 21V7l8-4 8 4v14"/>
                                <path d="M3 21l8-4"/>
                            </svg>
                            <span><?= format_number($property['area']) ?> م²</span>
                        </span>
                        <?php endif; ?>
                        <?php if ($property['floor']): ?>
                        <span class="meta-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="2" y1="8" x2="22" y2="8"/>
                                <line x1="2" y1="16" x2="22" y2="16"/>
                                <line x1="6" y1="4" x2="6" y2="20"/>
                                <line x1="18" y1="4" x2="18" y2="20"/>
                            </svg>
                            <span><?= e($property['floor']) ?></span>
                        </span>
                        <?php endif; ?>
                        <?php if ($property['finishing']): ?>
                        <span class="meta-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                <path d="M2 17l10 5 10-5"/>
                                <path d="M2 12l10 5 10-5"/>
                            </svg>
                            <span><?= e($property['finishing']) ?></span>
                        </span>
                        <?php endif; ?>
                    </div>

                    <div class="property-price-wrapper">
                        <div class="property-main-price">
                            <?= format_price((float)$property['price']) ?>
                        </div>
                        <span class="property-currency">
                            <?= e(setting('currency_symbol', 'ج.م')) ?>
                        </span>
                    </div>

                    <div class="property-actions">
                        <a href="<?= $whatsappUrl ?>" class="btn btn-primary btn-lg" target="_blank" rel="noopener noreferrer">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M17.472 14.382C17.232 13.974 16.368 13.878 15.912 14.022C15.192 14.238 14.352 14.91 13.512 16.326C12.672 17.742 10.752 18.126 9.108 17.106C7.464 16.086 6.54 14.382 6.54 12.33C6.54 10.842 7.056 9.534 7.896 8.49C8.736 7.446 10.008 6.582 11.592 6.222C12.312 6.054 13.248 6.03 13.824 6.03C14.244 6.03 14.688 6.066 15.084 6.114C15.684 6.162 16.296 6.258 16.83 6.45C17.364 6.642 17.772 6.942 18.048 7.326C18.324 7.71 18.402 8.13 18.306 8.538C18.21 8.958 18.006 9.366 17.73 9.762C17.394 10.23 16.992 10.674 16.62 11.13C15.42 12.426 14.634 13.506 14.634 13.506C14.562 13.758 14.622 13.998 14.85 14.13C15.078 14.25 15.384 14.322 15.702 14.34C16.056 14.358 16.512 14.334 16.92 14.274C17.172 14.244 17.652 14.13 17.838 13.974C18.024 13.818 18.102 13.578 17.958 13.434C17.79 13.278 17.574 13.2 17.472 13.092L17.472 14.382ZM12 2C6.486 2 2 6.486 2 12C2 14.202 3.174 16.2 5.1 17.568L3.282 21.882L7.608 20.07C8.94 21.978 10.896 23.16 12.996 23.16C18.51 23.16 23.16 18.51 23.16 12C23.16 6.486 18.51 2 12 2Z" fill="currentColor"/>
                            </svg>
                            <span><?= __('تواصل عبر واتساب') ?></span>
                        </a>
                        <button class="btn btn-outline btn-lg" onclick="shareProperty()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M14 1H6a3 3 0 0 0-3 3v6a3 3 0 0 0 3 3v6a3 3 0 0 0 3 3h6a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3V1H14z"/>
                            </svg>
                            <span><?= __('مشاركة') ?></span>
                        </button>
                    </div>

                    <div class="property-contact-card">
                        <div class="contact-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                        </div>
                        <div class="contact-info">
                            <h3><?= __('التواصل مع المكتب') ?></h3>
                            <p><?= __('لمزيد من التفاصيل أو لحجز معاينة، تواصل معنا عبر:') ?></p>
                            <a href="tel:<?= e(setting('office_phone', '')) ?>" class="contact-link">
                                <span><?= setting('office_phone', 'الاتصال بالمكتب') ?></span>
                            </a>
                            <a href="<?= $whatsappUrl ?>" class="contact-link contact-whatsapp" target="_blank" rel="noopener noreferrer">
                                <span><?= __('مراسلة عبر واتساب') ?></span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <section class="property-description" aria-labelledby="description-title">
                    <h2 id="description-title"><?= __('الوصف') ?></h2>
                    <div class="description-content">
                        <?= nl2br(e($property['description'] ?? __('لا يوجد وصف متاح لهذا العقار.'))) ?>
                    </div>
                </section>

                <!-- Features -->
                <?php if ($property['bedrooms'] > 0 || $property['bathrooms'] > 0 || $property['area'] > 0 || $property['floor'] || $property['finishing']): ?>
                <section class="property-features-section" aria-labelledby="features-title">
                    <h2 id="features-title"><?= __('المميزات والتفاصيل') ?></h2>
                    <div class="features-grid">
                        <?php if ($property['bedrooms'] > 0): ?>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                    <polyline points="9 22 9 12 15 12 15 22"/>
                                </svg>
                            </div>
                            <div class="feature-info">
                                <h3><?= __('غرف النوم') ?></h3>
                                <p><?= $property['bedrooms'] ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ($property['bathrooms'] > 0): ?>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M9 6 6.5 3.5a1.5 1.5 0 0 0-1-.5C4.683 3 4 3.683 4 4.5V17a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5"/>
                                    <line x1="2" y1="20" x2="22" y2="20"/>
                                </svg>
                            </div>
                            <div class="feature-info">
                                <h3><?= __('الحمامات') ?></h3>
                                <p><?= $property['bathrooms'] ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ($property['area'] > 0): ?>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 21h18"/>
                                    <path d="M5 21V7l8-4 8 4v14"/>
                                    <path d="M3 21l8-4"/>
                                </svg>
                            </div>
                            <div class="feature-info">
                                <h3><?= __('المساحة') ?></h3>
                                <p><?= format_number($property['area']) ?> م²</p>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ($property['floor']): ?>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <line x1="2" y1="8" x2="22" y2="8"/>
                                    <line x1="2" y1="16" x2="22" y2="16"/>
                                    <line x1="6" y1="4" x2="6" y2="20"/>
                                    <line x1="18" y1="4" x2="18" y2="20"/>
                                </svg>
                            </div>
                            <div class="feature-info">
                                <h3><?= __('الدور') ?></h3>
                                <p><?= e($property['floor']) ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ($property['finishing']): ?>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                                    <path d="M2 17l10 5 10-5"/>
                                    <path d="M2 12l10 5 10-5"/>
                                </svg>
                            </div>
                            <div class="feature-info">
                                <h3><?= __('التشطيب') ?></h3>
                                <p><?= e($property['finishing']) ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </section>
                <?php endif; ?>

                <!-- Map Placeholder -->
                <section class="property-map" aria-labelledby="map-title">
                    <h2 id="map-title"><?= __('الموقع') ?></h2>
                    <div class="map-placeholder" role="img" aria-label="<?= __('موقع العقار على الخريطة') ?>">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <p><?= e($property['city']) ?></p>
                        <a href="https://maps.google.com/?q=<?= urlencode(e($property['city'] . ', مصر')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                            <span><?= __('فتح في خرائط جوجل') ?></span>
                        </a>
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <div class="property-sidebar">
                <!-- Quick Contact -->
                <div class="sidebar-card quick-contact">
                    <h3><?= __('اتصل بنا الآن') ?></h3>
                    <p><?= __('لمزيد من التفاصيل أو لحجز معاينة لهذه العقار') ?></p>
                    <a href="<?= $whatsappUrl ?>" class="btn btn-success btn-lg btn-full" target="_blank" rel="noopener noreferrer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M17.472 14.382C17.232 13.974 16.368 13.878 15.912 14.022C15.192 14.238 14.352 14.91 13.512 16.326C12.672 17.742 10.752 18.126 9.108 17.106C7.464 16.086 6.54 14.382 6.54 12.33C6.54 10.842 7.056 9.534 7.896 8.49C8.736 7.446 10.008 6.582 11.592 6.222C12.312 6.054 13.248 6.03 13.824 6.03C14.244 6.03 14.688 6.066 15.084 6.114C15.684 6.162 16.296 6.258 16.83 6.45C17.364 6.642 17.772 6.942 18.048 7.326C18.324 7.71 18.402 8.13 18.306 8.538C18.21 8.958 18.006 9.366 17.73 9.762C17.394 10.23 16.992 10.674 16.62 11.13C15.42 12.426 14.634 13.506 14.634 13.506C14.562 13.758 14.622 13.998 14.85 14.13C15.078 14.25 15.384 14.322 15.702 14.34C16.056 14.358 16.512 14.334 16.92 14.274C17.172 14.244 17.652 14.13 17.838 13.974C18.024 13.818 18.102 13.578 17.958 13.434C17.79 13.278 17.574 13.2 17.472 13.092L17.472 14.382ZM12 2C6.486 2 2 6.486 2 12C2 14.202 3.174 16.2 5.1 17.568L3.282 21.882L7.608 20.07C8.94 21.978 10.896 23.16 12.996 23.16C18.51 23.16 23.16 18.51 23.16 12C23.16 6.486 18.51 2 12 2Z" fill="currentColor"/>
                        </svg>
                        <span><?= __('مراسلة على واتساب') ?></span>
                    </a>
                    <div class="whatsapp-message-preview">
                        <small><?= __('الرسالة المعدة مسبقاً:') ?></small>
                        <p><?= e($whatsappMessage) ?></p>
                    </div>
                </div>

                <!-- Property Summary -->
                <div class="sidebar-card property-summary">
                    <h3><?= __('ملخص العقار') ?></h3>
                    <table class="summary-table">
                        <tr>
                            <td><?= __('النوع') ?></td>
                            <td><?= e($property['type']) ?></td>
                        </tr>
                        <tr>
                            <td><?= __('نوع المعاملة') ?></td>
                            <td><?= e($property['transaction_type']) ?></td>
                        </tr>
                        <tr>
                            <td><?= __('المدينة') ?></td>
                            <td><?= e($property['city']) ?></td>
                        </tr>
                        <?php if ($property['bedrooms'] > 0): ?>
                        <tr>
                            <td><?= __('غرف النوم') ?></td>
                            <td><?= $property['bedrooms'] ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($property['bathrooms'] > 0): ?>
                        <tr>
                            <td><?= __('الحمامات') ?></td>
                            <td><?= $property['bathrooms'] ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($property['area'] > 0): ?>
                        <tr>
                            <td><?= __('المساحة') ?></td>
                            <td><?= format_number($property['area']) ?> م²</td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($property['floor']): ?>
                        <tr>
                            <td><?= __('الدور') ?></td>
                            <td><?= e($property['floor']) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($property['finishing']): ?>
                        <tr>
                            <td><?= __('التشطيب') ?></td>
                            <td><?= e($property['finishing']) ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td><?= __('الحالة') ?></td>
                            <td>
                                <span class="status-badge status-<?= $property['status'] ?>">
                                    <?php
                                    $statusLabels = [
                                        'active' => __('متاح'),
                                        'inactive' => __('غير متاح'),
                                        'sold' => __('مباع'),
                                        'rented' => __('مؤجر'),
                                    ];
                                    echo $statusLabels[$property['status']] ?? $property['status'];
                                    ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><?= __('تم الإضافة') ?></td>
                            <td><?= time_ago($property['created_at']) ?></td>
                        </tr>
                        <tr>
                            <td><?= __('المشاهدات') ?></td>
                            <td><?= (int)($property['views_count'] ?? 0) ?></td>
                        </tr>
                    </table>
                </div>

                <!-- Installment Calculator -->
                <div class="sidebar-card calculator-card">
                    <h3><?= __('حاسبة الأقساط') ?></h3>
                    <div class="calculator-form">
                        <div class="form-group">
                            <label class="form-label" for="calc-price"><?= __('سعر العقار') ?></label>
                            <div class="input-with-suffix">
                                <input type="number" id="calc-price" class="form-input" min="0" step="1000" value="<?= (int)($property['price'] ?? 0) ?>" readonly>
                                <span class="input-suffix">ج.م</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="calc-downpayment"><?= __('نسبة المقدم (%)') ?></label>
                            <div class="input-with-suffix">
                                <input type="number" id="calc-downpayment" class="form-input" min="0" max="100" step="1" value="20">
                                <span class="input-suffix">%</span>
                            </div>
                            <div class="range-wrapper">
                                <input type="range" id="calc-downpayment-range" min="0" max="100" step="1" value="20" class="form-range">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="calc-years"><?= __('عدد السنين') ?></label>
                            <div class="input-with-suffix">
                                <input type="number" id="calc-years" class="form-input" min="1" max="30" step="1" value="10">
                                <span class="input-suffix">سنة</span>
                            </div>
                            <div class="range-wrapper">
                                <input type="range" id="calc-years-range" min="1" max="30" step="1" value="10" class="form-range">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="calc-interest"><?= __('نسبة الفائدة السنوية (%)') ?></label>
                            <div class="input-with-suffix">
                                <input type="number" id="calc-interest" class="form-input" min="0" max="30" step="0.5" value="12">
                                <span class="input-suffix">%</span>
                            </div>
                        </div>
                        <div class="calculator-results" aria-live="polite">
                            <div class="result-item">
                                <span class="result-label"><?= __('القسط الشهري') ?></span>
                                <span class="result-value" id="result-monthly">0 ج.م</span>
                            </div>
                            <div class="result-item quarterly">
                                <span class="result-label"><?= __('القسط الربع سنوي') ?></span>
                                <span class="result-value" id="result-quarterly">0 ج.م</span>
                            </div>
                            <div class="result-item downpayment">
                                <span class="result-label"><?= __('المقدم') ?></span>
                                <span class="result-value" id="result-downpayment">0 ج.م</span>
                            </div>
                            <div class="result-item loan">
                                <span class="result-label"><?= __('المبلغ الممول') ?></span>
                                <span class="result-value" id="result-loan">0 ج.م</span>
                            </div>
                        </div>
                        <p class="calculator-disclaimer"><?= __('هذه الأرقام تقديرية، يرجى مراجعة البنك للحصول على التفاصيل الدقيقة') ?></p>
                    </div>
                </div>

                <!-- Contact / Actions -->
                <div class="sidebar-card contact-card">
                    <h3><?= __('طلب معاينة') ?></h3>
                    <form class="contact-form" action="<?= url('contact.php') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="property_id" value="<?= (int)($property['id'] ?? 0) ?>">
                        <input type="hidden" name="property_title" value="<?= e($property['title']) ?>">
                        <div class="form-group">
                            <label class="form-label" for="contact-name"><?= __('الاسم') ?></label>
                            <input type="text" id="contact-name" name="name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="contact-phone"><?= __('الهاتف') ?></label>
                            <input type="tel" id="contact-phone" name="phone" class="form-input" required dir="ltr">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="contact-message"><?= __('ملاحظات') ?></label>
                            <textarea id="contact-message" name="message" class="form-textarea" rows="3" placeholder="<?= __('متى تفضل المعاينة؟ أي تفاصيل إضافية؟') ?>"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            </svg>
                            <?= __('إرسال طلب المعاينة') ?>
                        </button>
                    </form>
                    <div class="contact-divider"></div>
                    <a href="<?= $whatsappUrl ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-full whatsapp-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="#25D366" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378 9.86 9.86 0 01-3.072-4.944 9.88 9.88 0 014.947-4.967 9.872 9.872 0 015.052 1.475 9.884 9.884 0 013.052 4.88c.024.213-.038.413-.14.574-.08.123-.204.212-.354.243a9.925 9.925 0 01-4.803.37 9.876 9.876 0 01-2.167-.61 9.82 9.82 0 01-1.607-1.206c-.108-.108-.22-.193-.33-.272"/>
                        </svg>
                        <?= __('تواصل واتساب') ?>
                    </a>
                </div>

                <!-- Similar Properties -->
                <?php if (!empty($similarProperties)): ?>
                <div class="sidebar-card similar-properties">
                    <h3><?= __('عقارات مشابهة') ?></h3>
                    <div class="similar-list">
                        <?php foreach ($similarProperties as $similar): ?>
                        <article class="similar-item">
                            <div class="similar-image">
                                <?php if (!empty($similar['main_image'])): ?>
                                <img src="<?= upload_asset($similar['main_image']) ?>" alt="<?= e($similar['title']) ?>" loading="lazy">
                                <?php else: ?>
                                <div class="similar-placeholder">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <polyline points="21 15 16 10 5 21"/>
                                    </svg>
                                </div>
                                <?php endif; ?>
                                <a href="<?= url("property/{$similar['slug']}") ?>" class="similar-link"></a>
                                <span class="badge badge-<?= $similar['transaction_type'] === 'بيع' ? 'sale' : 'rent' ?>"><?= e($similar['transaction_type']) ?></span>
                            </div>
                            <div class="similar-info">
                                <h4><a href="<?= url("property/{$similar['slug']}") ?>"><?= e(truncate($similar['title'], 30)) ?></a></h4>
                                <div class="similar-meta">
                                    <span><?= e($similar['city']) ?></span>
                                    <span><?= $similar['bedrooms'] > 0 ? $similar['bedrooms'] . ' غرف' : '' ?></span>
                                    <span><?= $similar['area'] > 0 ? format_number($similar['area']) . ' م²' : '' ?></span>
                                </div>
                                <div class="similar-price"><?= format_price((float)$similar['price']) ?></div>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery functionality
    initGallery();

    // Installment Calculator
    initInstallmentCalculator();

    // Share property
    window.shareProperty = function() {
        if (navigator.share) {
            navigator.share({
                title: '<?= e(addslashes($property['title'])) ?>',
                text: '<?= e(addslashes($property['title'])) ?> - <?= e(addslashes($property['city'])) ?>',
                url: window.location.href
            }).catch(() => {});
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(window.location.href).then(() {
                showToast('<?= __('تم نسخ الرابط') ?>', 'success');
            }).catch(() => {});
        }
    };

    // Track view (already handled by app.js, but ensure it runs)
    const propertyId = <?= (int)($property['id'] ?? 0) ?>;
    if (propertyId) {
        // View tracking is handled in app.js
    }
});

function initGallery() {
    const slides = document.querySelectorAll('.gallery-slide');
    const thumbs = document.querySelectorAll('.gallery-thumb');
    const zoomBtns = document.querySelectorAll('.gallery-zoom');

    if (slides.length === 0) return;

    let currentIndex = 0;

    function showSlide(index) {
        if (index < 0) index = slides.length - 1;
        if (index >= slides.length) index = 0;

        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });

        thumbs.forEach((thumb, i) => {
            thumb.classList.toggle('active', i === index);
        });

        currentIndex = index;
    }

    // Thumb click
    thumbs.forEach((thumb, index) => {
        thumb.addEventListener('click', () => {
            showSlide(index);
        });
    });

    // Zoom functionality
    zoomBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const slide = this.closest('.gallery-slide');
            const img = slide.querySelector('img');
            if (img) {
                // Open image in new tab or zoom modal
                window.open(img.src, '_blank');
            }
        });
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        const gallery = document.querySelector('.gallery-slider');
        if (!gallery) return;

        if (e.key === 'ArrowLeft') {
            showSlide(currentIndex - 1);
        } else if (e.key === 'ArrowRight') {
            showSlide(currentIndex + 1);
        }
    });
}

// Toast function for share fallback
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            ${type === 'success' ? '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>' : '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>'}
        </svg>
        <span>${message}</span>
    `;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('toast-hiding');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Installment Calculator Function
function initInstallmentCalculator() {
    const priceInput = document.getElementById('calc-price');
    const downpaymentInput = document.getElementById('calc-downpayment');
    const downpaymentRange = document.getElementById('calc-downpayment-range');
    const yearsInput = document.getElementById('calc-years');
    const yearsRange = document.getElementById('calc-years-range');
    const interestInput = document.getElementById('calc-interest');

    const resultMonthly = document.getElementById('result-monthly');
    const resultQuarterly = document.getElementById('result-quarterly');
    const resultDownpayment = document.getElementById('result-downpayment');
    const resultLoan = document.getElementById('result-loan');

    if (!priceInput || !downpaymentInput || !yearsInput || !interestInput) return;

    // Sync range inputs with number inputs
    function syncDownpayment() {
        downpaymentInput.value = downpaymentRange.value;
        calculate();
    }

    function syncDownpaymentFromInput() {
        downpaymentRange.value = downpaymentInput.value;
        calculate();
    }

    function syncYears() {
        yearsInput.value = yearsRange.value;
        calculate();
    }

    function syncYearsFromInput() {
        yearsRange.value = yearsInput.value;
        calculate();
    }

    downpaymentRange.addEventListener('input', syncDownpayment);
    downpaymentInput.addEventListener('input', syncDownpaymentFromInput);
    yearsRange.addEventListener('input', syncYears);
    yearsInput.addEventListener('input', syncYearsFromInput);
    interestInput.addEventListener('input', calculate);

    // Format number with commas
    function formatNumber(num) {
        return new Intl.NumberFormat('ar-EG').format(Math.round(num));
    }

    function calculate() {
        const price = parseFloat(priceInput.value) || 0;
        const downpaymentPercent = parseFloat(downpaymentInput.value) || 0;
        const years = parseFloat(yearsInput.value) || 0;
        const interestRate = parseFloat(interestInput.value) || 0;

        if (price <= 0 || years <= 0) {
            resultMonthly.textContent = '0 ج.م';
            resultQuarterly.textContent = '0 ج.م';
            resultDownpayment.textContent = '0 ج.م';
            resultLoan.textContent = '0 ج.م';
            return;
        }

        // Calculate downpayment amount
        const downpaymentAmount = price * (downpaymentPercent / 100);
        // Calculate loan amount
        const loanAmount = price - downpaymentAmount;

        // Monthly interest rate
        const monthlyRate = interestRate / 100 / 12;
        // Total number of payments
        const totalPayments = years * 12;

        let monthlyPayment = 0;

        if (monthlyRate > 0) {
            // Standard mortgage formula: P * (r(1+r)^n) / ((1+r)^n - 1)
            monthlyPayment = loanAmount * (monthlyRate * Math.pow(1 + monthlyRate, totalPayments)) / (Math.pow(1 + monthlyRate, totalPayments) - 1);
        } else {
            // No interest
            monthlyPayment = loanAmount / totalPayments;
        }

        const quarterlyPayment = monthlyPayment * 3;

        resultMonthly.textContent = formatNumber(monthlyPayment) + ' ج.م';
        resultQuarterly.textContent = formatNumber(quarterlyPayment) + ' ج.م';
        resultDownpayment.textContent = formatNumber(downpaymentAmount) + ' ج.م';
        resultLoan.textContent = formatNumber(loanAmount) + ' ج.م';
    }

    // Initial calculation
    calculate();
}
</script>