-- Aqarat Real Estate - Sample Properties Seed Data
-- Run this in phpMyAdmin on InfinityFree database: if0_43639454_aqarat
-- Character Set: utf8mb4

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

USE `if0_43639454_aqarat`;

-- =============================================
-- Settings (Site Configuration)
-- =============================================
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`, `group_name`, `description`, `is_public`) VALUES
('office_name', 'عقارات مصر', 'string', 'general', 'اسم المكتب العقاري', 1),
('office_phone', '02-12345678', 'string', 'general', 'هاتف المكتب', 1),
('office_email', 'info@aqarat-egypt.com', 'string', 'general', 'بريد المكتب الإلكتروني', 1),
('office_address', 'القاهرة، مصر', 'string', 'general', 'عنوان المكتب', 1),
('whatsapp_number', '01000000000', 'string', 'general', 'رقم الواتساب للتواصل', 1),

('primary_color', '#000000', 'color', 'appearance', 'اللون الأساسي (أسود)', 1),
('secondary_color', '#D4A843', 'color', 'appearance', 'اللون الثانوي (ذهبي)', 1),
('logo', '', 'file', 'appearance', 'الشعار (ملف صورة)', 1),
('favicon', '', 'file', 'appearance', 'أيقونة المتصفح', 1),

('currency', 'EGP', 'string', 'localization', 'كود العملة (ISO 4217)', 1),
('currency_symbol', 'ج.م', 'string', 'localization', 'رمز العملة', 1),
('default_locale', 'ar', 'string', 'localization', 'اللغة الافتراضية', 1),

('property_types', 'شقة,فيلا,أرض,محل,شاليه', 'string', 'properties', 'أنواع العقارات مفصولة بفواصل', 1),
('cities', 'القاهرة,الجيزة,الإسكندرية,الساحل الشمالي,العاصمة الإدارية', 'string', 'properties', 'المدن المتاحة مفصولة بفواصل', 1),
('transaction_types', 'بيع,إيجار', 'string', 'properties', 'أنواع المعاملات مفصولة بفواصل', 1),
('finishing_types', 'تشطيب كامل,نصف تشطيب,بدون تشطيب,سوبر لوكس', 'string', 'properties', 'أنواع التشطيب مفصولة بفواصل', 1),

('meta_title', 'عقارات مصر - أفضل العروض العقارية في مصر', 'string', 'seo', 'عنوان الميتا', 1),
('meta_description', 'ابحث عن شقتك أو فيلاك المثالية في القاهرة، الجيزة، الإسكندرية، الساحل الشمالي، والعاصمة الإدارية. عروض بيع وإيجار يومية.', 'text', 'seo', 'وصف الميتا', 1),
('meta_keywords', 'عقارات مصر، شقق للبيع، فلل للإيجار، أراضي، محلات، شاليهات، القاهرة، الجيزة، الإسكندرية', 'string', 'seo', 'كلمات مفتاحية', 1);

-- =============================================
-- Admin User (password: ArkanAdmin@2025!Secure#)
-- =============================================
INSERT INTO `users` (`username`, `password_hash`, `role`, `must_change_password`, `failed_attempts`, `locked_until`, `created_at`) VALUES
('admin', '$2y$12$dTW7c0jkfVKhSkwdMq5/Tu3UKDxkazRvndpNF8WNffhJytW4KLQx6', 'admin', 1, 0, NULL, NOW());

-- =============================================
-- Sample Properties (10 properties across cities and types)
-- =============================================

-- القاهرة - شقق للبيع
INSERT INTO `properties` (`type`, `transaction_type`, `title`, `description`, `price`, `currency`, `city`, `bedrooms`, `bathrooms`, `area`, `floor`, `finishing`, `images_json`, `featured`, `status`, `created_at`) VALUES
('شقة', 'بيع', 'شقة فاخرة في الزمالك - إطلالة نيل', 'شقة فاخرة بمساحة 180م² في قلب الزمالك، إطلالة مباشرة على النيل، 3 غرف نوم، 2 حمام، ريسبشن 3 قطع، مطبخ مجهز، تكييف مركزي، مكان سيارة، أمن وحراسة 24 ساعة.', 8500000, 'EGP', 'القاهرة', 3, 2, 180, 'الدور 5', 'سوبر لوكس', '["property_1.jpg", "property_1_2.jpg"]', 1, 'active', DATE_SUB(NOW(), INTERVAL 2 DAY));

('شقة', 'بيع', 'شقة حديثة في المعادي - بالقرب من المترو', 'شقة 120م² في المعادي، 2 غرفة نوم، 2 حمام، ريسبشن، مطبخ، شرفة، تشطيب كامل، بالقرب من محطة مترو المعادي، منطقة هادئة وخدمات متكاملة.', 3200000, 'EGP', 'القاهرة', 2, 2, 120, 'الدور 3', 'تشطيب كامل', '["property_2.jpg"]', 1, 'active', DATE_SUB(NOW(), INTERVAL 5 DAY));

('شقة', 'بيع', 'شقة عائلية في هليوبوليس - كوربة', 'شقة واسعة 200م² في كوربة هليوبوليس، 3 غرف نوم (ماستر)، 3 حمامات، ريسبشن كبير، مطبخ كبير، 2 شرفة، جراج، تشطيب سوبر لوكس، موقع مميز.', 6800000, 'EGP', 'القاهرة', 3, 3, 200, 'الدور 2', 'سوبر لوكس', '["property_3.jpg", "property_3_2.jpg", "property_3_3.jpg"]', 0, 'active', DATE_SUB(NOW(), INTERVAL 1 DAY));

-- القاهرة - شقق للإيجار
INSERT INTO `properties` (`type`, `transaction_type`, `title`, `description`, `price`, `currency`, `city`, `bedrooms`, `bathrooms`, `area`, `floor`, `finishing`, `images_json`, `featured`, `status`, `created_at`) VALUES
('شقة', 'إيجار', 'شقة مفروشة للإيجار في الدقي - إطلالة نيل', 'شقة مفروشة بالكامل 100م² في الدقي، إطلالة نيل، 2 غرفة نوم، 2 حمام، ريسبشن، مطبخ مجهز، تكييف، إنترنت، متاحة للإيجار الشهري/السنوي.', 25000, 'EGP', 'القاهرة', 2, 2, 100, 'الدور 8', 'تشطيب كامل', '["property_5.jpg"]', 0, 'active', DATE_SUB(NOW(), INTERVAL 4 DAY));

('شقة', 'إيجار', 'شقة عصرية للإيجار في مدينة نصر', 'شقة 90م² في حي الزهراء بمدينة نصر، 2 غرفة، حمام، ريسبشن، مطبخ، شرفة، تشطيب مودرن، بالقرب من الخدمات والمواصلات، مناسبة للعائلات الصغيرة.', 12000, 'EGP', 'القاهرة', 2, 1, 90, 'الدور 4', 'تشطيب كامل', '["property_6.jpg"]', 0, 'active', DATE_SUB(NOW(), INTERVAL 6 DAY));

-- الجيزة - فيلل للبيع
INSERT INTO `properties` (`type`, `transaction_type`, `title`, `description`, `price`, `currency`, `city`, `bedrooms`, `bathrooms`, `area`, `floor`, `finishing`, `images_json`, `featured`, `status`, `created_at`) VALUES
('فيلا', 'بيع', 'فيلا مستقلة في الشيخ زايد - كمبوند متميز', 'فيلا مستقلة 350م² أرضي + 200م² مباني، 5 غرف نوم (3 ماستر)، 4 حمامات، ريسبشن 4 قطع، مطبخ كبير، حديقة، حمام سباحة خاص، جراج 2 سيارة، تشطيب سوبر لوكس، داخل كمبوند راقٍ.', 22000000, 'EGP', 'الجيزة', 5, 4, 350, 'أرضي + دورين', 'سوبر لوكس', '["property_7.jpg", "property_7_2.jpg", "property_7_3.jpg", "property_7_4.jpg"]', 1, 'active', DATE_SUB(NOW(), INTERVAL 7 DAY));

('فيلا', 'بيع', 'تاون هاوس في 6 أكتوبر - كمبوند بورتو', 'تاون هاوس 250م² مباني على أرض 300م²، 4 غرف نوم، 3 حمامات، ريسبشن، مطبخ، حديقة خلفية، رووف، تشطيب كامل، داخل كمبوند بورتو أكتوبر بخدمات متكاملة.', 11500000, 'EGP', 'الجيزة', 4, 3, 250, 'أرضي + دور + رووف', 'تشطيب كامل', '["property_8.jpg", "property_8_2.jpg"]', 0, 'active', DATE_SUB(NOW(), INTERVAL 10 DAY));

-- الإسكندرية - شقق للبيع
INSERT INTO `properties` (`type`, `transaction_type`, `title`, `description`, `price`, `currency`, `city`, `bedrooms`, `bathrooms`, `area`, `floor`, `finishing`, `images_json`, `featured`, `status`, `created_at`) VALUES
('شقة', 'بيع', 'شقة بإطلالة بحرية في سيدي بشر - الإسكندرية', 'شقة 140م² في سيدي بشر، إطلالة مباشرة على البحر، 3 غرف نوم، 2 حمام، ريسبشن، مطبخ، شرفة واسعة، تشطيب سوبر لوكس، قريب من الكورنيش والخدمات.', 4200000, 'EGP', 'الإسكندرية', 3, 2, 140, 'الدور 7', 'سوبر لوكس', '["property_11.jpg", "property_11_2.jpg"]', 1, 'active', DATE_SUB(NOW(), INTERVAL 9 DAY));

('شقة', 'بيع', 'شقة في سموحة - الإسكندرية، موقع هادئ', 'شقة 110م² في سموحة، 2 غرفة نوم، 2 حمام، ريسبشن، مطبخ، شرفة، تشطيب كامل، منطقة راقية وهادئة، قريبة من المول والخدمات.', 2800000, 'EGP', 'الإسكندرية', 2, 2, 110, 'الدور 3', 'تشطيب كامل', '["property_12.jpg"]', 0, 'active', DATE_SUB(NOW(), INTERVAL 11 DAY));

-- الساحل الشمالي - شاليهات للبيع
INSERT INTO `properties` (`type`, `transaction_type`, `title`, `description`, `price`, `currency`, `city`, `bedrooms`, `bathrooms`, `area`, `floor`, `finishing`, `images_json`, `featured`, `status`, `created_at`) VALUES
('شاليه', 'بيع', 'شاليه فاخر في مارينا 7 - الساحل الشمالي', 'شاليه 180م² في مارينا 7، 3 غرف نوم، 3 حمامات، ريسبشن، مطبخ، تراس كبير بإطلالة بحر، حديقة، تشطيب سوبر لوكس، شاطئ خاص، نادي، أمن.', 15000000, 'EGP', 'الساحل الشمالي', 3, 3, 180, 'أرضي', 'سوبر لوكس', '["property_13.jpg", "property_13_2.jpg", "property_13_3.jpg"]', 1, 'active', DATE_SUB(NOW(), INTERVAL 14 DAY));

-- العاصمة الإدارية - شقق للبيع
INSERT INTO `properties` (`type`, `transaction_type`, `title`, `description`, `price`, `currency`, `city`, `bedrooms`, `bathrooms`, `area`, `floor`, `finishing`, `images_json`, `featured`, `status`, `created_at`) VALUES
('شقة', 'بيع', 'شقة في كمبوند ميدتاون - العاصمة الإدارية', 'شقة 135م² في ميدتاون بالعاصمة الإدارية، 3 غرف، 2 حمام، ريسبشن، مطبخ، تراس، تشطيب كامل، إطلالة على النهر الأخضر، تسليم 2025، سعر تنافسي.', 3800000, 'EGP', 'العاصمة الإدارية', 3, 2, 135, 'الدور 5', 'تشطيب كامل', '["property_16.jpg", "property_16_2.jpg"]', 1, 'active', DATE_SUB(NOW(), INTERVAL 16 DAY));

-- أرض للبيع
INSERT INTO `properties` (`type`, `transaction_type`, `title`, `description`, `price`, `currency`, `city`, `bedrooms`, `bathrooms`, `area`, `floor`, `finishing`, `images_json`, `featured`, `status`, `created_at`) VALUES
('أرض', 'بيع', 'أرض سكنية في التجمع الخامس - قطعة مميزة', 'أرض 500م² في التجمع الخامس، شارع رئيسي عرض 20م، واجهتين، خدمات كاملة (كهرباء، مياه، غاز، صرف)، رخصة بناء جاهزة، موقع استثماري ممتاز.', 18000000, 'EGP', 'القاهرة', 0, 0, 500, '', 'بدون تشطيب', '["property_20.jpg"]', 1, 'active', DATE_SUB(NOW(), INTERVAL 22 DAY));

-- =============================================
-- Clean rate limits
-- =============================================
TRUNCATE TABLE `rate_limits`;

-- =============================================
-- Verification
-- =============================================
SELECT type, transaction_type, city, COUNT(*) as count FROM properties WHERE status='active' GROUP BY type, transaction_type, city;
SELECT * FROM v_property_stats;

SET FOREIGN_KEY_CHECKS = 1;
