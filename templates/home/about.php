<?php
/**
 * About Page Template
 */
$locale = app_locale();
$dir = dir_attr();
$officeName = get_office_name();
$logo = get_logo();
?>
<section class="page-header-section" aria-labelledby="page-title">
    <div class="container">
        <nav class="breadcrumb" aria-label="مسار التنقل">
            <ol>
                <li><a href="<?= url('/') ?>"><?= __('الرئيسية') ?></a></li>
                <li aria-current="page"><?= __('من نحن') ?></li>
            </ol>
        </nav>
        <h1 id="page-title" class="page-title"><?= __('من نحن') ?></h1>
    </div>
</section>

<section class="section about-content" aria-labelledby="about-title">
    <div class="container">
        <div class="about-grid">
            <div class="about-text">
                <h2 id="about-title"><?= __('مرحباً بكم في ') . e($officeName) ?></h2>
                <p><?= __('نحن مكتب عقاري رائد في مصر، نقدم أفضل الحلول العقارية للعملاء الباحثين عن شقق، فلل، أراضٍ، محلات، وشاليهات في أبرز المدن المصرية.') ?></p>
                <p><?= __('بخبرة تمتد لسنوات في السوق العقاري المصري، نفخر بتقديم خدمة متميزة تجمع بين الاحترافية، الشفافية، والالتزام بتلبية احتياجات عملائنا.') ?></p>

                <h3><?= __('رسالتنا') ?></h3>
                <p><?= __('توفير تجربة عقارية سلسة وموثوقة، تساعد عملاءنا على اتخاذ قرارات استثمارية وسكنية صحيحة مبنية على معلومات دقيقة ودراسة سوقية متأنية.') ?></p>

                <h3><?= __('رؤيتنا') ?></h3>
                <p><?= __('أن نكون الخيار الأول والأكثر موثوقية للباحثين عن العقارات في مصر، من خلال الابتكار المستمر، والتوسع في خدماتنا، وبناء علاقات طويلة الأمد مع عملائنا.') ?></p>

                <h3><?= __('قيمنا') ?></h3>
                <ul class="values-list">
                    <li>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                        <span><?= __('الشفافية والنزاهة') ?></span>
                    </li>
                    <li>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                        <span><?= __('الاحترافية والخبرة') ?></span>
                    </li>
                    <li>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                        <span><?= __('رضا العميل أولاً') ?></span>
                    </li>
                    <li>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="M9 12l2 2 4-4"/>
                        </svg>
                        <span><?= __('الابتكار والتطوير') ?></span>
                    </li>
                </ul>
            </div>

            <div class="about-image">
                <div class="about-stats">
                    <div class="stat">
                        <div class="stat-number" data-count="500"><?= __('500+') ?></div>
                        <div class="stat-label"><?= __('عقار مسجل') ?></div>
                    </div>
                    <div class="stat">
                        <div class="stat-number" data-count="50"><?= __('50+') ?></div>
                        <div class="stat-label"><?= __('مدينة ومنطقة') ?></div>
                    </div>
                    <div class="stat">
                        <div class="stat-number" data-count="1000"><?= __('1000+') ?></div>
                        <div class="stat-label"><?= __('عميل سعيد') ?></div>
                    </div>
                    <div class="stat">
                        <div class="stat-number" data-count="10"><?= __('10+') ?></div>
                        <div class="stat-label"><?= __('سنوات خبرة') ?></div>
                    </div>
                </div>
                <div class="about-placeholder">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                        <path d="M12 7v7"/>
                        <path d="M9 10h6"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section (Optional) -->
<section class="section team-section" aria-labelledby="team-title">
    <div class="container">
        <h2 id="team-title" class="section-title text-center"><?= __('فريق العمل') ?></h2>
        <div class="team-grid">
            <!-- Team members would go here -->
            <div class="team-placeholder">
                <p><?= __('سيتم إضافة أعضاء الفريق قريباً') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section cta-section" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta-content">
            <h2 id="cta-title"><?= __('مستعد للبدء؟') ?></h2>
            <p><?= __('تواصل معنا اليوم ودعنا نساعدك في العثور على عقار أحلامك') ?></p>
            <div class="cta-actions">
                <a href="<?= url('contact.php') ?>" class="btn btn-primary btn-lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                    <span><?= __('اتصل بنا') ?></span>
                </a>
                <a href="<?= url('properties.php') ?>" class="btn btn-outline btn-lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                    <span><?= __('تصفح العقارات') ?></span>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate stats counters
    const statNumbers = document.querySelectorAll('.stat-number[data-count]');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.count);
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        el.textContent = target + '+';
                        clearInterval(timer);
                    } else {
                        el.textContent = Math.floor(current) + '+';
                    }
                }, 30);
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    statNumbers.forEach(el => observer.observe(el));
});
</script>