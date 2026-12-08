<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\Auth;
use App\Core\Upload;
use App\Core\CSRF;
use App\Models\Property;
use App\Models\Setting;
use App\Models\User;

/**
 * Admin Controller - Handles admin panel (authentication, dashboard, properties CRUD, settings)
 */
class AdminController
{
    private Database $db;
    private Auth $auth;
    private Property $propertyModel;
    private Setting $settingModel;
    private User $userModel;
    private Upload $upload;
    private CSRF $csrf;

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->auth = new Auth($db);
        $this->propertyModel = new Property($db);
        $this->settingModel = new Setting($db);
        $this->userModel = new User($db);
        $this->upload = new Upload();
        $this->csrf = new CSRF();
    }

    /**
     * Show login form
     */
    public function login(): void
    {
        // Redirect if already logged in
        if ($this->auth->check()) {
            redirect(url('admin/index.php'));
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLogin();
            return;
        }

        $this->renderAdmin('login', [
            'meta_title' => 'تسجيل دخول الإدارة - ' . setting('office_name', 'عقارات مصر'),
            'csrf_token' => $this->csrf->getToken(),
        ]);
    }

    /**
     * Handle login form submission
     */
    private function handleLogin(): void
    {
        // Verify CSRF
        if (!$this->csrf->verify()) {
            redirect_with(url('admin/login.php'), 'error', __('CSRF token mismatch'));
        }

        // Rate limiting by IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $rateLimiter = new \App\Core\RateLimiter($this->db);

        if ($rateLimiter->isLimited($ip, 'login')) {
            $minutes = $rateLimiter->getLockoutMinutesRemaining($ip, 'login');
            redirect_with(url('admin/login.php'), 'error', __('الحساب مقفل. حاول مرة أخرى بعد :minutes دقيقة.', ['minutes' => $minutes]));
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate
        $validator = new \App\Core\Validator($_POST, [
            'username' => 'required|min:3|max:50',
            'password' => 'required|min:1',
        ]);

        if (!$validator->validate()) {
            $rateLimiter->recordAttempt($ip, 'login');
            redirect_with(url('admin/login.php'), 'error', __('يرجء إدخال اسم المستخدم وكلمة المرور'));
        }

        // Attempt login
        if ($this->auth->attempt($username, $password)) {
            $rateLimiter->recordSuccess($ip, 'login');

            // Check if password change required
            if ($this->auth->mustChangePassword()) {
                redirect(url('admin/change-password.php'));
                return;
            }

            redirect_with(url('admin/index.php'), 'success', __('مرحباً بك في لوحة التحكم'));
        } else {
            $rateLimiter->recordAttempt($ip, 'login');
            $user = $this->userModel->findByUsername($username);
            if ($user && $rateLimiter->isLimited($ip, 'login')) {
                $minutes = $rateLimiter->getLockoutMinutesRemaining($ip, 'login');
                redirect_with(url('admin/login.php'), 'error', __('محاولات كثيرة جداً. تم قفل الحساب لـ 15 دقيقة.'));
            }
            redirect_with(url('admin/login.php'), 'error', __('بيانات دخول غير صحيحة'));
        }
    }

    /**
     * Logout
     */
    public function logout(): void
    {
        $this->auth->logout();
        redirect_with(url('admin/login.php'), 'success', __('تم تسجيل الخروج بنجاح'));
    }

    /**
     * Dashboard - requires admin auth
     */
    public function dashboard(): void
    {
        require_admin();

        // Statistics
        $stats = [
            'total_properties' => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM properties"),
            'active_properties' => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM properties WHERE status = 'active'"),
            'featured_properties' => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM properties WHERE featured = 1 AND status = 'active'"),
            'total_views' => (int)$this->db->fetchColumn("SELECT COALESCE(SUM(views_count), 0) FROM properties"),
            'pending_messages' => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0"),
        ];

        // Recent properties
        $recentProperties = $this->db->fetchAll(
            "SELECT id, title, type, transaction_type, city, price, status, featured, created_at
             FROM properties ORDER BY created_at DESC LIMIT 5"
        );

        $this->renderAdmin('dashboard', [
            'meta_title' => 'لوحة التحكم - ' . setting('office_name', 'عقارات مصر'),
            'stats' => $stats,
            'recentProperties' => $recentProperties,
            'user' => $this->auth->user(),
            'csrf_token' => $this->csrf->getToken(),
        ]);
    }

    /**
     * Properties list - requires admin auth
     */
    public function properties(): void
    {
        require_admin();

        // Filters
        $filters = [];
        $allowedFilters = ['search', 'type', 'transaction_type', 'city', 'status', 'featured'];
        foreach ($allowedFilters as $filter) {
            if (!empty($_GET[$filter]) && $_GET[$filter] !== 'all') {
                $filters[$filter] = $_GET[$filter];
            }
        }

        // Pagination
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        // Build query
        $sql = "SELECT * FROM properties WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (title LIKE :search OR id LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['type'])) {
            $sql .= " AND type = :type";
            $params['type'] = $filters['type'];
        }
        if (!empty($filters['transaction_type'])) {
            $sql .= " AND transaction_type = :transaction_type";
            $params['transaction_type'] = $filters['transaction_type'];
        }
        if (!empty($filters['city'])) {
            $sql .= " AND city = :city";
            $params['city'] = $filters['city'];
        }
        if (!empty($filters['status'])) {
            $sql .= " AND status = :status";
            $params['status'] = $filters['status'];
        }
        if (isset($filters['featured'])) {
            $sql .= " AND featured = :featured";
            $params['featured'] = $filters['featured'] === '1' ? 1 : 0;
        }

        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $params['limit'] = $perPage;
        $params['offset'] = $offset;

        $properties = $this->db->fetchAll($sql, $params);

        // Count total
        $countSql = str_replace("SELECT *", "SELECT COUNT(*)", $sql);
        $countSql = preg_replace('/\s+ORDER BY.*$/', '', $countSql);
        $countSql = preg_replace('/\s+LIMIT.*$/', '', $countSql);
        unset($params['limit'], $params['offset']);
        $totalCount = (int)$this->db->fetchColumn($countSql, $params);
        $totalPages = (int)ceil($totalCount / $perPage);

        // Filter options
        $propertyTypes = $this->settingModel->getPropertyTypes();
        $cities = $this->settingModel->getCities();
        $transactionTypes = $this->settingModel->getTransactionTypes();

        $this->renderAdmin('properties/index', [
            'meta_title' => 'إدارة العقارات - ' . setting('office_name', 'عقارات مصر'),
            'properties' => $properties,
            'filters' => $filters,
            'propertyTypes' => $propertyTypes,
            'cities' => $cities,
            'transactionTypes' => $transactionTypes,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_count' => $totalCount,
                'per_page' => $perPage,
            ],
            'csrf_token' => $this->csrf->getToken(),
        ]);
    }

    /**
     * Show property form (create/edit) - requires admin auth
     */
    public function propertyForm(?int $id = null): void
    {
        require_admin();

        $property = null;
        $isEdit = false;

        if ($id) {
            $property = $this->propertyModel->findByIdAdmin($id);
            if (!$property) {
                redirect_with(url('admin/properties.php'), 'error', __('العقار غير موجود'));
            }
            $isEdit = true;
        }

        // Get form options
        $propertyTypes = $this->settingModel->getPropertyTypes();
        $cities = $this->settingModel->getCities();
        $transactionTypes = $this->settingModel->getTransactionTypes();
        $finishingTypes = $this->settingModel->getFinishingTypes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePropertyForm($id, $isEdit);
            return;
        }

        $this->renderAdmin('properties/form', [
            'meta_title' => ($isEdit ? 'تعديل' : 'إضافة') . ' عقار - ' . setting('office_name', 'عقارات مصر'),
            'property' => $property,
            'isEdit' => $isEdit,
            'propertyTypes' => $propertyTypes,
            'cities' => $cities,
            'transactionTypes' => $transactionTypes,
            'finishingTypes' => $finishingTypes,
            'csrf_token' => $this->csrf->getToken(),
        ]);
    }

    /**
     * Handle property form submission
     */
    private function handlePropertyForm(?int $id, bool $isEdit): void
    {
        // Verify CSRF
        if (!$this->csrf->verify()) {
            redirect_with(url('admin/properties.php'), 'error', __('CSRF token mismatch'));
        }

        // Validate
        $validator = new \App\Core\Validator($_POST, [
            'type' => 'required|in:' . implode(',', $this->settingModel->getPropertyTypes()),
            'transaction_type' => 'required|in:' . implode(',', $this->settingModel->getTransactionTypes()),
            'title' => 'required|min:3|max:255',
            'description' => 'max:5000',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:EGP,USD,EUR,SAR',
            'city' => 'required|in:' . implode(',', $this->settingModel->getCities()),
            'bedrooms' => 'integer|min:0|max:20',
            'bathrooms' => 'integer|min:0|max:20',
            'area' => 'required|numeric|min:0',
            'floor' => 'max:50',
            'finishing' => 'in:' . implode(',', $this->settingModel->getFinishingTypes()),
            'status' => 'required|in:active,inactive,sold,rented',
            'meta_title' => 'max:255',
            'meta_description' => 'max:500',
        ]);

        if (!$validator->validate()) {
            set_old($_POST);
            redirect_with(url('admin/property-form.php' . ($isEdit ? '?id=' . $id : '')), 'error', $validator->firstError('title') ?? __('يرجى تصحيح الأخطاء'));
        }

        $data = $validator->validated();

        // Handle image uploads
        $images = $this->handleImageUploads($id);

        // If editing, keep existing images unless new ones uploaded
        if ($isEdit && empty($images['uploaded']) && empty($images['errors'])) {
            $property = $this->propertyModel->findByIdAdmin($id);
            $images['uploaded'] = $property['images'] ?? [];
        }

        $featured = isset($data['featured']) ? 1 : 0;

        $propertyData = [
            'type' => $data['type'],
            'transaction_type' => $data['transaction_type'],
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'price' => (float)$data['price'],
            'currency' => $data['currency'],
            'city' => $data['city'],
            'bedrooms' => (int)($data['bedrooms'] ?? 0),
            'bathrooms' => (int)($data['bathrooms'] ?? 0),
            'area' => (float)$data['area'],
            'floor' => $data['floor'] ?? null,
            'finishing' => $data['finishing'] ?? null,
            'featured' => $featured,
            'status' => $data['status'],
        ];

        if ($isEdit) {
            $success = $this->propertyModel->update($id, $propertyData, $images['uploaded']);
            if ($success) {
                clear_old();
                redirect_with(url('admin/properties.php'), 'success', __('تم تحديث العقار بنجاح'));
            } else {
                redirect_with(url('admin/property-form.php?id=' . $id), 'error', __('حدث خطأ أثناء التحديث'));
            }
        } else {
            $propertyId = $this->propertyModel->create($propertyData, $images['uploaded']);
            if ($propertyId) {
                clear_old();
                redirect_with(url('admin/properties.php'), 'success', __('تم إضافة العقار بنجاح'));
            } else {
                redirect_with(url('admin/property-form.php'), 'error', __('حدث خطأ أثناء الإضافة'));
            }
        }
    }

    /**
     * Handle image uploads
     */
    private function handleImageUploads(?int $propertyId = null): array
    {
        $uploaded = [];
        $errors = [];

        if (!isset($_FILES['images']) || empty($_FILES['images']['name'][0])) {
            return ['uploaded' => [], 'errors' => []];
        }

        $files = $_FILES['images'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;

            $_FILES['single_image'] = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i],
            ];

            $prefix = $propertyId ? "property_{$propertyId}" : 'property';
            $result = $this->upload->upload('single_image', $prefix);
            unset($_FILES['single_image']);

            if ($result['success']) {
                $uploaded[] = $result['filename'];
            } else {
                $errors[] = $result['error'];
            }
        }

        return ['uploaded' => $uploaded, 'errors' => $errors];
    }

    /**
     * Delete property - requires admin auth
     */
    public function deleteProperty(int $id): void
    {
        require_admin();

        // Verify CSRF
        if (!$this->csrf->verify()) {
            json_response(['success' => false, 'message' => __('CSRF token mismatch')], 419);
        }

        $success = $this->propertyModel->delete($id);

        if ($success) {
            json_response(['success' => true, 'message' => __('تم حذف العقار بنجاح')]);
        } else {
            json_response(['success' => false, 'message' => __('حدث خطأ أثناء الحذف')], 500);
        }
    }

    /**
     * Toggle featured status - requires admin auth
     */
    public function toggleFeatured(int $id): void
    {
        require_admin();

        if (!$this->csrf->verify()) {
            json_response(['success' => false, 'message' => __('CSRF token mismatch')], 419);
        }

        $success = $this->propertyModel->toggleFeatured($id);

        if ($success) {
            $property = $this->propertyModel->findByIdAdmin($id);
            json_response([
                'success' => true,
                'message' => $property['featured'] ? __('تم تفعيل العقار المميز') : __('تم إلغاء تفعيل العقار المميز'),
                'featured' => $property['featured'],
            ]);
        } else {
            json_response(['success' => false, 'message' => __('حدث خطأ')], 500);
        }
    }

    /**
     * Toggle property status - requires admin auth
     */
    public function toggleStatus(int $id): void
    {
        require_admin();

        if (!$this->csrf->verify()) {
            json_response(['success' => false, 'message' => __('CSRF token mismatch')], 419);
        }

        $success = $this->propertyModel->toggleStatus($id);

        if ($success) {
            $property = $this->propertyModel->findByIdAdmin($id);
            json_response([
                'success' => true,
                'message' => $property['status'] === 'active' ? __('تم تفعيل العقار') : __('تم تعطيل العقار'),
                'status' => $property['status'],
            ]);
        } else {
            json_response(['success' => false, 'message' => __('حدث خطأ')], 500);
        }
    }

    /**
     * Delete property image - requires admin auth
     */
    public function deleteImage(int $propertyId, string $filename): void
    {
        require_admin();

        if (!$this->csrf->verify()) {
            json_response(['success' => false, 'message' => __('CSRF token mismatch')], 419);
        }

        $success = $this->propertyModel->deleteImage($propertyId, $filename);

        if ($success) {
            json_response(['success' => true, 'message' => __('تم حذف الصورة بنجاح')]);
        } else {
            json_response(['success' => false, 'message' => __('حدث خطأ أو الصورة غير موجودة')], 500);
        }
    }

    /**
     * Reorder property images - requires admin auth
     */
    public function reorderImages(int $propertyId): void
    {
        require_admin();

        if (!$this->csrf->verify()) {
            json_response(['success' => false, 'message' => __('CSRF token mismatch')], 419);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $orderedFilenames = $input['images'] ?? [];

        if (empty($orderedFilenames)) {
            json_response(['success' => false, 'message' => __('لا توجد صور للترتيب')], 400);
        }

        $success = $this->propertyModel->reorderImages($propertyId, $orderedFilenames);

        if ($success) {
            json_response(['success' => true, 'message' => __('تم تحديث ترتيب الصور')]);
        } else {
            json_response(['success' => false, 'message' => __('حدث خطأ في الترتيب')], 500);
        }
    }

    /**
     * Messages list (Mini CRM) - requires admin auth
     */
    public function messages(): void
    {
        require_admin();

        // Handle POST actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleMessageAction();
            return;
        }

        // Handle CSV export
        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $this->exportMessagesCsv();
            return;
        }

        // Filters
        $filters = [
            'status' => $_GET['status'] ?? 'all',
            'search' => trim($_GET['search'] ?? ''),
            'property_id' => !empty($_GET['property_id']) ? (int)$_GET['property_id'] : null,
        ];

        // Pagination
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 25;
        $offset = ($page - 1) * $perPage;

        // Build query
        $sql = "
            SELECT cm.*, p.title as property_title
            FROM contact_messages cm
            LEFT JOIN properties p ON cm.property_id = p.id
            WHERE 1=1
        ";
        $params = [];

        if ($filters['status'] !== 'all') {
            $sql .= " AND cm.status = :status";
            $params['status'] = $filters['status'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (cm.name LIKE :search OR cm.email LIKE :search OR cm.message LIKE :search OR cm.property_id LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['property_id'])) {
            $sql .= " AND cm.property_id = :property_id";
            $params['property_id'] = $filters['property_id'];
        }

        $sql .= " ORDER BY cm.created_at DESC LIMIT :limit OFFSET :offset";
        $params['limit'] = $perPage;
        $params['offset'] = $offset;

        $messages = $this->db->fetchAll($sql, $params);

        // Count total - build count query without LIMIT/OFFSET
        $countSql = "
            SELECT COUNT(*)
            FROM contact_messages cm
            LEFT JOIN properties p ON cm.property_id = p.id
            WHERE 1=1
        ";
        $countParams = [];
        if ($filters['status'] !== 'all') {
            $countSql .= " AND cm.status = :status";
            $countParams['status'] = $filters['status'];
        }
        if (!empty($filters['search'])) {
            $countSql .= " AND (cm.name LIKE :search OR cm.email LIKE :search OR cm.message LIKE :search OR cm.property_id LIKE :search)";
            $countParams['search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['property_id'])) {
            $countSql .= " AND cm.property_id = :property_id";
            $countParams['property_id'] = $filters['property_id'];
        }
        $totalCount = (int)$this->db->fetchColumn($countSql, $countParams);
        $totalPages = (int)ceil($totalCount / $perPage);

        // Status counts for badges
        $statusCounts = [
            'new' => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'"),
            'contacted' => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM contact_messages WHERE status = 'contacted'"),
            'viewing' => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM contact_messages WHERE status = 'viewing'"),
            'closed' => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM contact_messages WHERE status = 'closed'"),
        ];

        $this->renderAdmin('messages', [
            'meta_title' => __('رسائل الزوار') . ' - ' . setting('office_name', 'عقارات مصر'),
            'messages' => $messages,
            'filters' => $filters,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_count' => $totalCount,
                'per_page' => $perPage,
                'offset' => $offset,
            ],
            'status_counts' => $statusCounts,
            'csrf_token' => $this->csrf->getToken(),
        ]);
    }

    /**
     * Handle message actions (update status, update notes, toggle read, delete)
     */
    private function handleMessageAction(): void
    {
        require_admin();

        if (!$this->csrf->verify()) {
            redirect_with(url('admin/messages.php'), 'error', __('CSRF token mismatch'));
        }

        $action = $_GET['action'] ?? '';
        $messageId = (int)($_POST['message_id'] ?? 0);

        if (!$messageId) {
            redirect_with(url('admin/messages.php'), 'error', __('معرف الرسالة مطلوب'));
        }

        switch ($action) {
            case 'update_status':
                $status = $_POST['status'] ?? '';
                $allowedStatuses = ['new', 'contacted', 'viewing', 'closed'];
                if (!in_array($status, $allowedStatuses)) {
                    redirect_with(url('admin/messages.php'), 'error', __('حالة غير صالحة'));
                }

                $this->db->query(
                    "UPDATE contact_messages SET status = :status WHERE id = :id",
                    ['status' => $status, 'id' => $messageId]
                );
                redirect_with(url('admin/messages.php'), 'success', __('تم تحديث حالة الرسالة'));
                break;

            case 'update_notes':
                $notes = trim($_POST['notes'] ?? '');
                $this->db->query(
                    "UPDATE contact_messages SET notes = :notes WHERE id = :id",
                    ['notes' => $notes ?: null, 'id' => $messageId]
                );
                redirect_with(url('admin/messages.php'), 'success', __('تم حفظ الملاحظة'));
                break;

            case 'toggle_read':
                $this->db->query(
                    "UPDATE contact_messages SET is_read = 1 - is_read WHERE id = :id",
                    ['id' => $messageId]
                );
                redirect_with(url('admin/messages.php'), 'success', __('تم التحديث'));
                break;

            case 'delete':
                $this->db->query(
                    "DELETE FROM contact_messages WHERE id = :id",
                    ['id' => $messageId]
                );
                redirect_with(url('admin/messages.php'), 'success', __('تم حذف الرسالة'));
                break;

            default:
                redirect_with(url('admin/messages.php'), 'error', __('إجراء غير معروف'));
        }
    }

    /**
     * Export messages to CSV
     */
    private function exportMessagesCsv(): void
    {
        require_admin();

        $filters = [];
        $params = [];

        $sql = "
            SELECT cm.*, p.title as property_title
            FROM contact_messages cm
            LEFT JOIN properties p ON cm.property_id = p.id
            WHERE 1=1
        ";

        if (!empty($_GET['status']) && $_GET['status'] !== 'all') {
            $sql .= " AND cm.status = :status";
            $params['status'] = $_GET['status'];
        }

        if (!empty($_GET['search'])) {
            $sql .= " AND (cm.name LIKE :search OR cm.email LIKE :search OR cm.message LIKE :search OR cm.property_id LIKE :search)";
            $params['search'] = '%' . $_GET['search'] . '%';
        }

        if (!empty($_GET['property_id'])) {
            $sql .= " AND cm.property_id = :property_id";
            $params['property_id'] = (int)$_GET['property_id'];
        }

        $sql .= " ORDER BY cm.created_at DESC";

        $messages = $this->db->fetchAll($sql, $params);

        // CSV headers
        $headers = [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Subject',
            'Message',
            'Property ID',
            'Property Title',
            'Status',
            'Notes',
            'Is Read',
            'IP Address',
            'Created At',
        ];

        // Status translation
        $statusMap = [
            'new' => 'جديد',
            'contacted' => 'تم التواصل',
            'viewing' => 'معاينة',
            'closed' => 'تم الإغلاق',
        ];

        // Generate CSV
        $filename = 'messages_' . date('Y-m-d_H-i-s') . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // UTF-8 BOM for Excel compatibility
        echo "\xEF\xBB\xBF";

        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);

        foreach ($messages as $msg) {
            fputcsv($output, [
                $msg['id'],
                $msg['name'],
                $msg['email'],
                $msg['phone'] ?? '',
                $msg['subject'] ?? '',
                $msg['message'],
                $msg['property_id'] ?? '',
                $msg['property_title'] ?? '',
                $statusMap[$msg['status']] ?? $msg['status'],
                $msg['notes'] ?? '',
                $msg['is_read'] ? 'نعم' : 'لا',
                $msg['ip_address'] ?? '',
                $msg['created_at'],
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * Settings page - requires admin auth
     */
    public function settings(): void
    {
        require_admin();

        $groupedSettings = $this->settingModel->getGrouped();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleSettings();
            return;
        }

        $this->renderAdmin('settings', [
            'meta_title' => 'إعدادات الموقع - ' . setting('office_name', 'عقارات مصر'),
            'settings' => $groupedSettings,
            'csrf_token' => $this->csrf->getToken(),
        ]);
    }

    /**
     * Handle settings form submission
     */
    private function handleSettings(): void
    {
        require_admin();

        if (!$this->csrf->verify()) {
            redirect_with(url('admin/settings.php'), 'error', __('CSRF token mismatch'));
        }

        $settings = [];

        // General settings
        $generalFields = ['office_name', 'office_phone', 'office_email', 'office_address', 'whatsapp_number'];
        foreach ($generalFields as $field) {
            if (isset($_POST[$field])) {
                $settings[$field] = trim($_POST[$field]);
            }
        }

        // Appearance settings
        $appearanceFields = ['primary_color', 'secondary_color'];
        foreach ($appearanceFields as $field) {
            if (isset($_POST[$field])) {
                $settings[$field] = trim($_POST[$field]);
            }
        }

        // Handle logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $result = $this->upload->upload('logo', 'logo');
            if ($result['success']) {
                $settings['logo'] = $result['filename'];
            }
        }

        // Handle favicon upload
        if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
            $result = $this->upload->upload('favicon', 'favicon');
            if ($result['success']) {
                $settings['favicon'] = $result['filename'];
            }
        }

        // Localization settings
        $localizationFields = ['currency', 'currency_symbol', 'default_locale'];
        foreach ($localizationFields as $field) {
            if (isset($_POST[$field])) {
                $settings[$field] = trim($_POST[$field]);
            }
        }

        // SEO settings
        $seoFields = ['meta_title', 'meta_description', 'meta_keywords'];
        foreach ($seoFields as $field) {
            if (isset($_POST[$field])) {
                $settings[$field] = trim($_POST[$field]);
            }
        }

        // Property options (comma separated)
        $propertyOptions = ['property_types', 'cities', 'transaction_types', 'finishing_types'];
        foreach ($propertyOptions as $field) {
            if (isset($_POST[$field])) {
                $settings[$field] = trim($_POST[$field]);
            }
        }

        // Save all settings
        $count = $this->settingModel->setMultiple($settings);

        // Update global settings cache
        global $settings;
        $settings = $this->settingModel->getAll();

        redirect_with(url('admin/settings.php'), 'success', __('تم حفظ الإعدادات بنجاح') . " ({$count} إعداد)");
    }

    /**
     * Change password page - requires admin auth
     */
    public function changePassword(): void
    {
        require_admin();

        // If user doesn't need to change password and it's not forced, redirect to dashboard
        if (!$this->auth->mustChangePassword() && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(url('admin/index.php'));
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleChangePassword();
            return;
        }

        $this->renderAdmin('change-password', [
            'meta_title' => 'تغيير كلمة المرور - ' . setting('office_name', 'عقارات مصر'),
            'csrf_token' => $this->csrf->getToken(),
            'forced' => $this->auth->mustChangePassword(),
        ]);
    }

    /**
     * Handle change password
     */
    private function handleChangePassword(): void
    {
        require_admin();

        if (!$this->csrf->verify()) {
            redirect_with(url('admin/change-password.php'), 'error', __('CSRF token mismatch'));
        }

        $validator = new \App\Core\Validator($_POST, [
            'current_password' => 'required',
            'new_password' => 'required|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/',
            'confirm_password' => 'required|confirmed:new_password',
        ], [
            'new_password.regex' => __('كلمة المرور يجب أن تكون 8 أحرف على الأقل، وتحتوي على حرف كبير، حرف صغير، رقم، ورمز خاص.'),
            'confirm_password.confirmed' => __('كلمتا المرور غير متطابقتين'),
        ]);

        if (!$validator->validate()) {
            redirect_with(url('admin/change-password.php'), 'error', $validator->firstError('new_password') ?? __('يرجى تصحيح الأخطاء'));
        }

        $userId = $this->auth->id();
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];

        // Verify current password
        $user = $this->userModel->findById($userId);
        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            redirect_with(url('admin/change-password.php'), 'error', __('كلمة المرور الحالية غير صحيحة'));
        }

        // Update password
        $success = $this->auth->changePassword($userId, $newPassword);

        if ($success) {
            redirect_with(url('admin/index.php'), 'success', __('تم تغيير كلمة المرور بنجاح'));
        } else {
            redirect_with(url('admin/change-password.php'), 'error', __('حدث خطأ أثناء تغيير كلمة المرور'));
        }
    }

    /**
     * Render admin view with admin layout
     */
    private function renderAdmin(string $view, array $data = []): void
    {
        extract($data);
        ob_start();
        $viewFile = TEMPLATES_PATH . '/admin/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            http_response_code(404);
            echo "Admin view not found: $view";
        }
        $content = ob_get_clean();
        $layoutFile = TEMPLATES_PATH . '/admin/layout.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }
}