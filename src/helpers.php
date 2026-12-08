<?php

/**
 * Global helper functions
 */

if (!function_exists('config')) {
    function config(string $key, $default = null): mixed {
        $keys = explode('.', $key);
        $value = $_ENV;

        foreach ($keys as $k) {
            if (is_array($value) && array_key_exists($k, $value)) {
                $value = $value[$k];
            } else {
                return $default;
            }
        }

        return $value;
    }
}

if (!function_exists('env')) {
    function env(string $key, $default = null): mixed {
        return $_ENV[$key] ?? $default;
    }
}

if (!function_exists('route')) {
    function route(string $name, array $params = []): string {
        $routes = [
            'home' => '/',
            'properties' => '/properties.php',
            'property.detail' => '/property.php',
            'admin.dashboard' => '/admin/index.php',
            'admin.login' => '/admin/login.php',
            'admin.logout' => '/admin/logout.php',
            'admin.properties' => '/admin/properties.php',
            'admin.property.create' => '/admin/property-form.php',
            'admin.property.edit' => '/admin/property-form.php',
            'admin.settings' => '/admin/settings.php',
            'admin.change-password' => '/admin/change-password.php',
        ];

        $path = $routes[$name] ?? '/';
        $baseUrl = rtrim($_ENV['APP_URL'] ?? '', '/');

        // Replace route parameters
        foreach ($params as $key => $value) {
            $path = str_replace("{{$key}}", $value, $path);
        }

        // Add query parameters for non-route params
        $queryParams = array_diff_key($params, array_flip(array_keys($routes[$name] ?? [])));
        if (!empty($queryParams)) {
            $path .= '?' . http_build_query($queryParams);
        }

        return $baseUrl . $path;
    }
}

if (!function_exists('url')) {
    function url(string $path = '', array $params = []): string {
        $baseUrl = rtrim($_ENV['APP_URL'] ?? '', '/');

        // Clean URLs for property detail
        if (str_starts_with($path, 'property/') && str_contains($path, '-')) {
            return $baseUrl . '/' . ltrim($path, '/');
        }

        $url = $baseUrl . '/' . ltrim($path, '/');
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }
        return $url;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('upload_asset')) {
    function upload_asset(string $filename): string {
        return url('uploads/' . ltrim($filename, '/'));
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        global $csrf;
        return $csrf->getToken();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string {
        global $csrf;
        return $csrf->input();
    }
}

if (!function_exists('method_field')) {
    function method_field(string $method): string {
        return '<input type="hidden" name="_method" value="' . strtoupper($method) . '">';
    }
}

if (!function_exists('old')) {
    function old(string $key, $default = ''): string {
        return \App\Core\Session::getOld($key, $default);
    }
}

if (!function_exists('flash')) {
    function flash(string $key, ?string $message = null): ?string {
        if ($message !== null) {
            \App\Core\Session::flash($key, $message);
            return null;
        }
        return \App\Core\Session::getFlash($key);
    }
}

if (!function_exists('has_flash')) {
    function has_flash(string $key): bool {
        return \App\Core\Session::hasFlash($key);
    }
}

if (!function_exists('__')) {
    function __(string $key, array $replace = []): string {
        global $i18n;
        return $i18n->translate($key, $replace);
    }
}

if (!function_exists('e')) {
    function e(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('e_attr')) {
    function e_attr(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('format_price')) {
    function format_price(float $price, ?string $currency = null): string {
        $currency = $currency ?? setting('currency', 'EGP');
        $symbol = setting('currency_symbol', 'ج.م');
        $locale = app_locale();

        // Use number_format instead of NumberFormatter (intl extension not required)
        $formatted = number_format($price, 0, '.', ',');

        if ($locale === 'ar') {
            // Arabic: symbol before number
            return $formatted . ' ' . $symbol;
        } else {
            // English: symbol after number
            return $formatted . ' ' . $symbol;
        }
    }
}

if (!function_exists('format_number')) {
    function format_number(float|int $number, int $decimals = 0): string {
        $locale = app_locale();
        // Use number_format instead of NumberFormatter (intl extension not required)
        return number_format($number, $decimals, '.', ',');
    }
}

if (!function_exists('setting')) {
    function setting(string $key, $default = null): mixed {
        return $GLOBALS['settings'][$key] ?? $default;
    }
}

if (!function_exists('app_locale')) {
    function app_locale(): string {
        global $i18n;
        return $i18n->getLocale();
    }
}

if (!function_exists('is_rtl')) {
    function is_rtl(): bool {
        return app_locale() === 'ar';
    }
}

if (!function_exists('dir_attr')) {
    function dir_attr(): string {
        return is_rtl() ? 'rtl' : 'ltr';
    }
}

if (!function_exists('lang_attr')) {
    function lang_attr(): string {
        return app_locale();
    }
}

if (!function_exists('is_ajax')) {
    function is_ajax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}

if (!function_exists('json_response')) {
    function json_response(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): void {
        header('Location: ' . $url);
        exit;
    }
}

if (!function_exists('redirect_with')) {
    function redirect_with(string $url, string $type, string $message): void {
        flash($type, $message);
        redirect($url);
    }
}

if (!function_exists('back')) {
    function back(): void {
        $referer = $_SERVER['HTTP_REFERER'] ?? url('/');
        redirect($referer);
    }
}

if (!function_exists('back_with')) {
    function back_with(string $type, string $message): void {
        flash($type, $message);
        back();
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool {
        global $auth;
        return $auth->check() && $auth->user()['role'] === 'admin';
    }
}

if (!function_exists('require_admin')) {
    function require_admin(): void {
        global $auth;
        if (!$auth->check() || $auth->user()['role'] !== 'admin') {
            redirect(url('admin/login.php'));
        }
    }
}

if (!function_exists('require_guest')) {
    function require_guest(): void {
        global $auth;
        if ($auth->check()) {
            redirect(url('admin/index.php'));
        }
    }
}

if (!function_exists('active_class')) {
    function active_class(string $current, string $target, string $active = 'active'): string {
        return $current === $target ? $active : '';
    }
}

if (!function_exists('active_class_start')) {
    function active_class_start(string $current, string $target, string $active = 'active'): string {
        return str_starts_with($current, $target) ? $active : '';
    }
}

if (!function_exists('truncate')) {
    function truncate(string $text, int $length = 100, string $ending = '...'): string {
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length - mb_strlen($ending)) . $ending;
    }
}

if (!function_exists('time_ago')) {
    function time_ago(string $datetime): string {
        $time = strtotime($datetime);
        $now = time();
        $diff = $now - $time;

        $periods = [
            'year' => 31536000,
            'month' => 2592000,
            'week' => 604800,
            'day' => 86400,
            'hour' => 3600,
            'minute' => 60,
            'second' => 1,
        ];

        foreach ($periods as $period => $seconds) {
            if ($diff >= $seconds) {
                $value = floor($diff / $seconds);
                $locale = app_locale();

                if ($locale === 'ar') {
                    $labels = [
                        'year' => ['سنة', 'سنتين', 'سنوات'],
                        'month' => ['شهر', 'شهران', 'أشهر'],
                        'week' => ['أسبوع', 'أسبوعين', 'أسابيع'],
                        'day' => ['يوم', 'يومين', 'أيام'],
                        'hour' => ['ساعة', 'ساعتين', 'ساعات'],
                        'minute' => ['دقيقة', 'دقيقتين', 'دقائق'],
                        'second' => ['ثانية', 'ثانيتين', 'ثوانٍ'],
                    ];
                } else {
                    $labels = [
                        'year' => ['year', 'years'],
                        'month' => ['month', 'months'],
                        'week' => ['week', 'weeks'],
                        'day' => ['day', 'days'],
                        'hour' => ['hour', 'hours'],
                        'minute' => ['minute', 'minutes'],
                        'second' => ['second', 'seconds'],
                    ];
                }

                $label = $labels[$period];
                if ($locale === 'ar') {
                    if ($value === 1) return "منذ {$label[0]}";
                    if ($value === 2) return "منذ {$label[1]}";
                    if ($value >= 3 && $value <= 10) return "منذ {$value} {$label[2]}";
                    return "منذ {$value} {$label[2]}";
                } else {
                    $text = $value === 1 ? $label[0] : $label[1];
                    return "{$value} {$text} ago";
                }
            }
        }

        return app_locale() === 'ar' ? 'الآن' : 'just now';
    }
}

if (!function_exists('whatsapp_url')) {
    function whatsapp_url(string $message = ''): string {
        $number = setting('whatsapp_number', '01000000000');
        // Remove non-digits
        $number = preg_replace('/\D/', '', $number);
        // Ensure it starts with country code (20 for Egypt)
        if (str_starts_with($number, '0')) {
            $number = '20' . substr($number, 1);
        } elseif (!str_starts_with($number, '20')) {
            $number = '20' . $number;
        }

        $url = "https://wa.me/{$number}";
        if ($message) {
            $url .= '?text=' . urlencode($message);
        }
        return $url;
    }
}

if (!function_exists('property_whatsapp_message')) {
    function property_whatsapp_message(array $property): string {
        $title = $property['title'] ?? '';
        $id = (int)($property['id'] ?? 0);
        $locale = app_locale();

        if ($locale === 'ar') {
            return "أهلاً، مهتم أعرف تفاصيل أكتر عن: {$title} - كود #{$id}";
        } else {
            return "Hello, I'm interested in more details about: {$title} - Code #{$id}";
        }
    }
}

if (!function_exists('get_property_types')) {
    function get_property_types(): array {
        try {
            $settingModel = new \App\Models\Setting($GLOBALS['db'] ?? \App\Core\Database::getInstance());
            return $settingModel->getPropertyTypes();
        } catch (\Exception $e) {
            return ['شقة', 'فيلا', 'أرض', 'محل', 'شاليه'];
        }
    }
}

if (!function_exists('get_cities')) {
    function get_cities(): array {
        try {
            $settingModel = new \App\Models\Setting($GLOBALS['db'] ?? \App\Core\Database::getInstance());
            return $settingModel->getCities();
        } catch (\Exception $e) {
            return ['القاهرة', 'الجيزة', 'الإسكندرية', 'الساحل الشمالي', 'العاصمة الإدارية'];
        }
    }
}

if (!function_exists('get_transaction_types')) {
    function get_transaction_types(): array {
        try {
            $settingModel = new \App\Models\Setting($GLOBALS['db'] ?? \App\Core\Database::getInstance());
            return $settingModel->getTransactionTypes();
        } catch (\Exception $e) {
            return ['بيع', 'إيجار'];
        }
    }
}

if (!function_exists('generate_slug')) {
    function generate_slug(string $title, int $id): string {
        // Arabic to Latin transliteration map
        $arabicMap = [
            'ا' => 'a', 'أ' => 'a', 'إ' => 'e', 'آ' => 'a', 'ء' => '',
            'ب' => 'b', 'ت' => 't', 'ث' => 'th', 'ج' => 'j', 'ح' => 'h', 'خ' => 'kh',
            'د' => 'd', 'ذ' => 'dh', 'ر' => 'r', 'ز' => 'z', 'س' => 's', 'ش' => 'sh',
            'ص' => 's', 'ض' => 'd', 'ط' => 't', 'ظ' => 'z', 'ع' => 'a', 'غ' => 'gh',
            'ف' => 'f', 'ق' => 'q', 'ك' => 'k', 'ل' => 'l', 'م' => 'm', 'ن' => 'n',
            'ه' => 'h', 'ة' => 'h', 'و' => 'w', 'ي' => 'y', 'ى' => 'a', 'ؤ' => 'u', 'ئ' => 'i',
            ' ' => '-', '_' => '-',
            // Arabic-Indic numbers
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ];

        $result = '';
        $len = mb_strlen($title, 'UTF-8');
        for ($i = 0; $i < $len; $i++) {
            $char = mb_substr($title, $i, 1, 'UTF-8');
            if (isset($arabicMap[$char])) {
                $result .= $arabicMap[$char];
            } elseif (ctype_alnum($char)) {
                $result .= strtolower($char);
            } else {
                $result .= '-';
            }
        }

        // Clean up multiple dashes
        $result = preg_replace('/-+/', '-', $result);
        $result = trim($result, '-');

        // Append ID for uniqueness
        $result .= '-' . $id;

        return $result;
    }
}

if (!function_exists('get_primary_color')) {
    function get_primary_color(): string {
        return setting('primary_color', '#000000') ?? '#000000';
    }
}

if (!function_exists('get_secondary_color')) {
    function get_secondary_color(): string {
        return setting('secondary_color', '#D4A843') ?? '#D4A843';
    }
}

if (!function_exists('get_office_name')) {
    function get_office_name(): string {
        return setting('office_name', 'عقارات مصر') ?? 'عقارات مصر';
    }
}

if (!function_exists('get_logo')) {
    function get_logo(): string {
        $logo = setting('logo', '') ?? '';
        return $logo ? upload_asset($logo) : asset('images/logo.png');
    }
}

if (!function_exists('lighten_color')) {
    function lighten_color(string $hex, int $percent = 10): string {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $rgb = [];
        for ($i = 0; $i < 3; $i++) {
            $color = hexdec(substr($hex, $i * 2, 2));
            $color = min(255, $color + (255 * $percent / 100));
            $rgb[] = str_pad(dechex($color), 2, '0', STR_PAD_LEFT);
        }
        return '#' . implode('', $rgb);
    }
}

if (!function_exists('darken_color')) {
    function darken_color(string $hex, int $percent = 10): string {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $rgb = [];
        for ($i = 0; $i < 3; $i++) {
            $color = hexdec(substr($hex, $i * 2, 2));
            $color = max(0, $color - (255 * $percent / 100));
            $rgb[] = str_pad(dechex($color), 2, '0', STR_PAD_LEFT);
        }
        return '#' . implode('', $rgb);
    }
}