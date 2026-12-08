<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Auth;
use App\Core\CSRF;
use App\Core\Upload;
use App\Models\Property;
use App\Models\Setting;

/**
 * API Controller - Handles AJAX endpoints for frontend interactions
 */
class ApiController
{
    private Database $db;
    private Auth $auth;
    private CSRF $csrf;
    private Property $propertyModel;
    private Setting $settingModel;
    private Upload $upload;

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->auth = new Auth($db);
        $this->csrf = new CSRF();
        $this->propertyModel = new Property($db);
        $this->settingModel = new Setting($db);
        $this->upload = new Upload();
    }

    /**
     * Get properties for AJAX filtering (used by properties page)
     */
    public function properties(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        // Get filter parameters
        $filters = [];
        $allowedFilters = ['type', 'transaction_type', 'city', 'min_price', 'max_price', 'bedrooms', 'bathrooms', 'min_area', 'max_area', 'finishing', 'search', 'featured', 'sort'];
        foreach ($allowedFilters as $filter) {
            if (!empty($_GET[$filter]) && $_GET[$filter] !== 'all') {
                $filters[$filter] = $_GET[$filter];
            }
        }

        // Map sort parameter
        if (!empty($filters['sort'])) {
            $sortMap = [
                'newest' => ['created_at', 'DESC'],
                'oldest' => ['created_at', 'ASC'],
                'price_low' => ['price', 'ASC'],
                'price_high' => ['price', 'DESC'],
                'area_large' => ['area', 'DESC'],
                'area_small' => ['area', 'ASC'],
            ];
            [$filters['order_by'], $filters['order_dir']] = $sortMap[$filters['sort']] ?? ['created_at', 'DESC'];
        }

        // Pagination
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = (int)($_GET['per_page'] ?? 12);
        $offset = ($page - 1) * $perPage;

        // Get properties
        $properties = $this->propertyModel->getAll($filters, $perPage, $offset);
        $totalCount = $this->propertyModel->count($filters);
        $totalPages = (int)ceil($totalCount / $perPage);

        json_response([
            'success' => true,
            'data' => [
                'properties' => $properties,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                    'total_count' => $totalCount,
                    'per_page' => $perPage,
                    'has_more' => $page < $totalPages,
                ],
            ],
        ]);
    }

    /**
     * Get single property details (for modal or AJAX)
     */
    public function property(int $id): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $property = $this->propertyModel->findById($id);

        if (!$property) {
            json_response([
                'success' => false,
                'message' => __('العقار غير موجود'),
            ], 404);
        }

        json_response([
            'success' => true,
            'data' => $property,
        ]);
    }

    /**
     * Get filter options (types, cities, transactions, finishing)
     */
    public function filterOptions(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        json_response([
            'success' => true,
            'data' => [
                'property_types' => $this->settingModel->getPropertyTypes(),
                'cities' => $this->settingModel->getCities(),
                'transaction_types' => $this->settingModel->getTransactionTypes(),
                'finishing_types' => $this->settingModel->getFinishingTypes(),
                'price_range' => $this->propertyModel->getPriceRange(),
                'area_range' => $this->propertyModel->getAreaRange(),
                'max_bedrooms' => $this->propertyModel->getMaxBedrooms(),
                'max_bathrooms' => $this->propertyModel->getMaxBathrooms(),
            ],
        ]);
    }

    /**
     * Get featured properties (for homepage slider)
     */
    public function featured(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $limit = (int)($_GET['limit'] ?? 6);
        $properties = $this->propertyModel->getFeatured($limit);

        json_response([
            'success' => true,
            'data' => $properties,
        ]);
    }

    /**
     * Get latest properties (for homepage)
     */
    public function latest(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $limit = (int)($_GET['limit'] ?? 6);
        $properties = $this->propertyModel->getLatest($limit);

        json_response([
            'success' => true,
            'data' => $properties,
        ]);
    }

    /**
     * Search properties (autocomplete/suggestions)
     */
    public function search(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $query = trim($_GET['q'] ?? '');

        if (mb_strlen($query) < 2) {
            json_response(['success' => true, 'data' => []]);
        }

        $properties = $this->db->fetchAll(
            "SELECT id, title, type, transaction_type, city, price, images_json
             FROM properties
             WHERE status = 'active'
             AND (title LIKE :query OR description LIKE :query)
             ORDER BY featured DESC, created_at DESC
             LIMIT 10",
            ['query' => '%' . $query . '%']
        );

        // Format for autocomplete
        $results = [];
        foreach ($properties as $prop) {
            $images = json_decode($prop['images_json'] ?? '[]', true) ?: [];
            $results[] = [
                'id' => $prop['id'],
                'title' => $prop['title'],
                'type' => $prop['type'],
                'transaction_type' => $prop['transaction_type'],
                'city' => $prop['city'],
                'price' => (float)$prop['price'],
                'formatted_price' => format_price((float)$prop['price']),
                'image' => $images[0] ?? null,
                'url' => url("property.php?id={$prop['id']}"),
            ];
        }

        json_response([
            'success' => true,
            'data' => $results,
        ]);
    }

    /**
     * Upload images (admin only)
     */
    public function uploadImages(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        // Require admin authentication
        if (!$this->auth->check() || $this->auth->user()['role'] !== 'admin') {
            json_response(['success' => false, 'message' => __('غير مصرح')], 403);
        }

        // Verify CSRF
        if (!$this->csrf->verify()) {
            json_response(['success' => false, 'message' => __('CSRF token mismatch')], 419);
        }

        if (!isset($_FILES['images'])) {
            json_response(['success' => false, 'message' => __('لا توجد صور مرفوعة')], 400);
        }

        $files = $_FILES['images'];
        $count = count($files['name']);
        $uploaded = [];
        $errors = [];

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;

            $_FILES['single_image'] = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i],
            ];

            $result = $this->upload->upload('single_image', 'property');
            unset($_FILES['single_image']);

            if ($result['success']) {
                $uploaded[] = [
                    'filename' => $result['filename'],
                    'url' => upload_url($result['filename']),
                    'size' => $result['size'],
                ];
            } else {
                $errors[] = $result['error'];
            }
        }

        json_response([
            'success' => !empty($uploaded),
            'data' => [
                'uploaded' => $uploaded,
                'errors' => $errors,
            ],
            'message' => empty($uploaded) ? __('فشل رفع جميع الصور') : (empty($errors) ? __('تم رفع الصور بنجاح') : __('تم رفع بعض الصور مع أخطاء')),
        ]);
    }

    /**
     * Delete uploaded image (admin only)
     */
    public function deleteUploadedImage(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if (!$this->auth->check() || $this->auth->user()['role'] !== 'admin') {
            json_response(['success' => false, 'message' => __('غير مصرح')], 403);
        }

        if (!$this->csrf->verify()) {
            json_response(['success' => false, 'message' => __('CSRF token mismatch')], 419);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $filename = $input['filename'] ?? '';

        if (!$filename) {
            json_response(['success' => false, 'message' => __('اسم الملف مطلوب')], 400);
        }

        $success = $this->upload->delete($filename);

        json_response([
            'success' => $success,
            'message' => $success ? __('تم حذف الصورة') : __('الصورة غير موجودة أو تعذر الحذف'),
        ]);
    }

    /**
     * Get settings (public settings only)
     */
    public function settings(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $publicSettings = $this->settingModel->getAll();

        // Filter only public settings
        $filtered = [];
        $allowedPublicKeys = [
            'office_name', 'office_phone', 'office_email', 'office_address',
            'whatsapp_number', 'primary_color', 'secondary_color', 'logo',
            'favicon', 'currency', 'currency_symbol', 'default_locale',
            'meta_title', 'meta_description', 'meta_keywords',
            'property_types', 'cities', 'transaction_types', 'finishing_types',
        ];

        foreach ($allowedPublicKeys as $key) {
            if (isset($publicSettings[$key])) {
                $filtered[$key] = $publicSettings[$key];
            }
        }

        json_response([
            'success' => true,
            'data' => $filtered,
        ]);
    }

    /**
     * Submit contact form (AJAX)
     */
    public function contact(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if (!$this->csrf->verify()) {
            json_response(['success' => false, 'message' => __('CSRF token mismatch')], 419);
        }

        // Rate limiting by IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $rateLimiter = new \App\Core\RateLimiter($this->db);

        if ($rateLimiter->isLimited($ip, 'contact')) {
            json_response([
                'success' => false,
                'message' => __('محاولات كثيرة جداً. يرجى المحاولة لاحقاً.'),
            ], 429);
        }

        $validator = new \App\Core\Validator($_POST, [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'max:20',
            'subject' => 'max:200',
            'message' => 'required|min:10|max:2000',
            'property_id' => 'integer|exists:properties,id',
        ]);

        if (!$validator->validate()) {
            $rateLimiter->recordAttempt($ip, 'contact');
            json_response([
                'success' => false,
                'message' => $validator->firstError('name') ?? __('يرجى تصحيح الأخطاء'),
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $this->db->insert('contact_messages', [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'property_id' => $data['property_id'] ?? null,
            'ip_address' => $ip,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $rateLimiter->recordSuccess($ip, 'contact');

        json_response([
            'success' => true,
            'message' => __('تم إرسال رسالتك بنجاح، سنتواصل معك قريباً'),
        ]);
    }

    /**
     * Get similar properties
     */
    public function similar(int $id): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $property = $this->propertyModel->findById($id);

        if (!$property) {
            json_response(['success' => false, 'message' => __('العقار غير موجود')], 404);
        }

        $similarProperties = $this->propertyModel->getAll([
            'city' => $property['city'],
            'type' => $property['type'],
        ], 4, 0);

        // Remove current property
        $similarProperties = array_filter($similarProperties, fn($p) => $p['id'] !== $id);
        $similarProperties = array_values(array_slice($similarProperties, 0, 4));

        json_response([
            'success' => true,
            'data' => $similarProperties,
        ]);
    }

    /**
     * Track property view (increment counter)
     */
    public function trackView(int $id): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $property = $this->propertyModel->findById($id);

        if (!$property) {
            json_response(['success' => false, 'message' => __('العقار غير موجود')], 404);
        }

        $this->db->query(
            "UPDATE properties SET views_count = views_count + 1 WHERE id = :id",
            ['id' => $id]
        );

        json_response([
            'success' => true,
            'data' => [
                'views_count' => $property['views_count'] + 1,
            ],
        ]);
    }
}