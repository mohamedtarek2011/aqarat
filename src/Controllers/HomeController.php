<?php

namespace App\Controllers;

use App\Core\Database;
use App\Models\Property;
use App\Models\Setting;

/**
 * Home Controller - Handles homepage and public pages
 */
class HomeController
{
    private Database $db;
    private Property $propertyModel;
    private Setting $settingModel;

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->propertyModel = new Property($db);
        $this->settingModel = new Setting($db);
    }

    /**
     * Homepage - Featured and latest properties
     */
    public function index(): void
    {
        // Get featured properties (limit 6)
        $featuredProperties = $this->propertyModel->getFeatured(6);

        // Get latest properties (limit 6)
        $latestProperties = $this->propertyModel->getLatest(6);

        // Get property types for filter links
        $propertyTypes = $this->settingModel->getPropertyTypes();

        // Get cities for filter links
        $cities = $this->settingModel->getCities();

        // Page metadata
        $metaTitle = setting('meta_title', 'عقارات مصر - أفضل العروض العقارية في مصر');
        $metaDescription = setting('meta_description', 'ابحث عن شقتك أو فيلاك المثالية في القاهرة، الجيزة، الإسكندرية، الساحل الشمالي، والعاصمة الإدارية. عروض بيع وإيجار يومية.');

        // Render view
        $this->render('home/index', [
            'featuredProperties' => $featuredProperties,
            'latestProperties' => $latestProperties,
            'propertyTypes' => $propertyTypes,
            'cities' => $cities,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
        ]);
    }

    /**
     * About page
     */
    public function about(): void
    {
        $this->render('home/about', [
            'meta_title' => 'من نحن - ' . setting('office_name', 'عقارات مصر'),
            'meta_description' => 'تعرف على مكتب عقارات مصر، خبرتنا في السوق العقاري المصري، وفريق العمل.',
        ]);
    }

    /**
     * Contact page
     */
    public function contact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleContactForm();
            return;
        }

        $this->render('home/contact', [
            'meta_title' => 'اتصل بنا - ' . setting('office_name', 'عقارات مصر'),
            'meta_description' => 'تواصل مع مكتب عقارات مصر للاستفسارات والعروض العقارية.',
        ]);
    }

    /**
     * Handle contact form submission
     */
    private function handleContactForm(): void
    {
        // Verify CSRF
        if (!csrf_verify()) {
            redirect_with(url('/contact'), 'error', __('CSRF token mismatch'));
        }

        // Validate input
        $validator = new \App\Core\Validator($_POST, [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'max:20',
            'subject' => 'max:200',
            'message' => 'required|min:10|max:2000',
        ], [
            'name.required' => __('الاسم مطلوب'),
            'email.required' => __('البريد الإلكتروني مطلوب'),
            'email.email' => __('بريد إلكتروني غير صحيح'),
            'message.required' => __('الرسالة مطلوبة'),
            'message.min' => __('الرسالة قصيرة جداً'),
        ]);

        if (!$validator->validate()) {
            set_old($_POST);
            redirect_with(url('/contact'), 'error', $validator->firstError('name') ?? __('يرجى تصحيح الأخطاء'));
        }

        // Save message
        $data = $validator->validated();
        $this->db->insert('contact_messages', [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'property_id' => null,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        clear_old();
        redirect_with(url('/contact'), 'success', __('تم إرسال رسالتك بنجاح، سنتواصل معك قريباً'));
    }

    /**
     * Set language
     */
    public function setLocale(): void
    {
        $locale = $_GET['lang'] ?? 'ar';
        $available = ['ar', 'en'];

        if (in_array($locale, $available, true)) {
            $i18n = new \App\Core\I18n();
            $i18n->setLocale($locale);
        }

        // Redirect back
        $referer = $_SERVER['HTTP_REFERER'] ?? url('/');
        redirect($referer);
    }

    /**
     * Render view with layout
     */
    private function render(string $view, array $data = []): void
    {
        // Extract data to variables
        extract($data);

        // Start output buffering
        ob_start();

        // Include view file
        $viewFile = TEMPLATES_PATH . '/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            http_response_code(404);
            echo "View not found: $view";
        }

        $content = ob_get_clean();

        // Include layout
        $layoutFile = TEMPLATES_PATH . '/layout.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }
}