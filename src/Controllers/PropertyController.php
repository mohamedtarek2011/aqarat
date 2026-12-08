<?php

namespace App\Controllers;

use App\Core\Database;
use App\Models\Property;
use App\Models\Setting;

/**
 * Property Controller - Handles property listing and detail pages
 */
class PropertyController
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
     * Properties listing with filters and pagination
     */
    public function index(): void
    {
        // Get filter parameters
        $filters = $this->getFiltersFromRequest();

        // Pagination
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 12;
        $offset = ($page - 1) * $perPage;

        // Get properties
        $properties = $this->propertyModel->getAll($filters, $perPage, $offset);
        $totalCount = $this->propertyModel->count($filters);
        $totalPages = (int)ceil($totalCount / $perPage);

        // Get filter options for dropdowns
        $propertyTypes = $this->settingModel->getPropertyTypes();
        $cities = $this->settingModel->getCities();
        $transactionTypes = $this->settingModel->getTransactionTypes();
        $finishingTypes = $this->settingModel->getFinishingTypes();

        // Get price/area ranges for slider limits
        $priceRange = $this->propertyModel->getPriceRange();
        $areaRange = $this->propertyModel->getAreaRange();
        $maxBedrooms = $this->propertyModel->getMaxBedrooms();
        $maxBathrooms = $this->propertyModel->getMaxBathrooms();

        // Page metadata
        $metaTitle = __('العقارات المتاحة') . ' - ' . setting('office_name', 'عقارات مصر');
        $metaDescription = __('ابحث عن عقارك المثالي من بين آلاف العروض في القاهرة، الجيزة، الإسكندرية، الساحل الشمالي، والعاصمة الإدارية.');

        // Render view
        $this->render('property/index', [
            'properties' => $properties,
            'filters' => $filters,
            'propertyTypes' => $propertyTypes,
            'cities' => $cities,
            'transactionTypes' => $transactionTypes,
            'finishingTypes' => $finishingTypes,
            'priceRange' => $priceRange,
            'areaRange' => $areaRange,
            'maxBedrooms' => $maxBedrooms,
            'maxBathrooms' => $maxBathrooms,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_count' => $totalCount,
                'per_page' => $perPage,
                'offset' => $offset,
            ],
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
        ]);
    }

    /**
     * Property detail page - supports both ID and slug
     */
    public function show($idOrSlug = null): void
    {
        // Try to get property by slug first, then by ID
        $property = null;

        if ($idOrSlug === null) {
            $idOrSlug = $_GET['id'] ?? $_GET['slug'] ?? 0;
        }

        // Check if it's a slug (contains non-numeric characters)
        if (is_string($idOrSlug) && !ctype_digit($idOrSlug)) {
            $property = $this->propertyModel->findBySlug($idOrSlug);
        } else {
            $property = $this->propertyModel->findById((int)$idOrSlug);
        }

        if (!$property) {
            $this->render404();
            return;
        }

        // Increment view count
        $this->db->query(
            "UPDATE properties SET views_count = views_count + 1 WHERE id = :id",
            ['id' => $property['id']]
        );

        // Get similar properties (same city, same type, different id)
        $similarProperties = $this->propertyModel->getAll([
            'city' => $property['city'],
            'type' => $property['type'],
        ], 4, 0);

        // Remove current property from similar
        $similarProperties = array_filter($similarProperties, fn($p) => $p['id'] !== $property['id']);
        $similarProperties = array_slice($similarProperties, 0, 4);

        // Get property types for navigation
        $propertyTypes = $this->settingModel->getPropertyTypes();
        $cities = $this->settingModel->getCities();

        // WhatsApp message
        $whatsappMessage = property_whatsapp_message($property);
        $whatsappUrl = whatsapp_url($whatsappMessage);

        // Page metadata
        $metaTitle = $property['title'] . ' - ' . setting('office_name', 'عقارات مصر');
        $metaDescription = truncate(strip_tags($property['description']), 160);

        // Render view
        $this->render('property/show', [
            'property' => $property,
            'similarProperties' => array_values($similarProperties),
            'propertyTypes' => $propertyTypes,
            'cities' => $cities,
            'whatsappUrl' => $whatsappUrl,
            'whatsappMessage' => $whatsappMessage,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
        ]);
    }

    /**
     * Compare properties page
     */
    public function compare(): void
    {
        $compareIds = isset($_GET['ids']) ? array_filter(array_map('intval', explode(',', $_GET['ids']))) : [];

        // Limit to 3 properties
        $compareIds = array_slice(array_unique($compareIds), 0, 3);

        $properties = [];
        foreach ($compareIds as $id) {
            $property = $this->propertyModel->findById($id);
            if ($property) {
                $property['price_per_meter'] = $property['area'] > 0
                    ? round($property['price'] / $property['area'], 2)
                    : 0;
                $property['downpayment_20'] = round($property['price'] * 0.2, 2);
                $properties[] = $property;
            }
        }

        $this->render('property/compare', [
            'properties' => $properties,
            'meta_title' => __('مقارنة العقارات') . ' - ' . setting('office_name', 'عقارات مصر'),
            'meta_description' => __('قارن بين عقارات متعددة لمعرفة أفضل صفقة لك'),
        ]);
    }

    /**
     * Extract filters from request
     */
    private function getFiltersFromRequest(): array
    {
        $filters = [];

        // Type filter
        if (!empty($_GET['type']) && $_GET['type'] !== 'all') {
            $filters['type'] = $_GET['type'];
        }

        // Transaction filter
        if (!empty($_GET['transaction']) && $_GET['transaction'] !== 'all') {
            $filters['transaction'] = $_GET['transaction'];
        }

        // City filter
        if (!empty($_GET['city']) && $_GET['city'] !== 'all') {
            $filters['city'] = $_GET['city'];
        }

        // Price range
        if (!empty($_GET['min_price']) && is_numeric($_GET['min_price'])) {
            $filters['min_price'] = (float)$_GET['min_price'];
        }
        if (!empty($_GET['max_price']) && is_numeric($_GET['max_price'])) {
            $filters['max_price'] = (float)$_GET['max_price'];
        }

        // Bedrooms
        if (!empty($_GET['bedrooms']) && is_numeric($_GET['bedrooms'])) {
            $filters['bedrooms'] = (int)$_GET['bedrooms'];
        }

        // Bathrooms
        if (!empty($_GET['bathrooms']) && is_numeric($_GET['bathrooms'])) {
            $filters['bathrooms'] = (int)$_GET['bathrooms'];
        }

        // Area range
        if (!empty($_GET['min_area']) && is_numeric($_GET['min_area'])) {
            $filters['min_area'] = (float)$_GET['min_area'];
        }
        if (!empty($_GET['max_area']) && is_numeric($_GET['max_area'])) {
            $filters['max_area'] = (float)$_GET['max_area'];
        }

        // Finishing
        if (!empty($_GET['finishing']) && $_GET['finishing'] !== 'all') {
            $filters['finishing'] = $_GET['finishing'];
        }

        // Search
        if (!empty($_GET['search'])) {
            $filters['search'] = trim($_GET['search']);
        }

        // Featured only
        if (!empty($_GET['featured'])) {
            $filters['featured'] = true;
        }

        // Sorting
        $orderBy = $_GET['sort'] ?? 'newest';
        $sortMap = [
            'newest' => ['created_at', 'DESC'],
            'oldest' => ['created_at', 'ASC'],
            'price_low' => ['price', 'ASC'],
            'price_high' => ['price', 'DESC'],
            'area_large' => ['area', 'DESC'],
            'area_small' => ['area', 'ASC'],
        ];
        [$filters['order_by'], $filters['order_dir']] = $sortMap[$orderBy] ?? ['created_at', 'DESC'];

        return $filters;
    }

    /**
     * Render 404 page
     */
    private function render404(): void
    {
        http_response_code(404);
        $this->render('errors/404', [
            'meta_title' => 'صفحة غير موجودة - ' . setting('office_name', 'عقارات مصر'),
        ]);
    }

    /**
     * Render view with layout
     */
    private function render(string $view, array $data = []): void
    {
        extract($data);
        ob_start();
        $viewFile = TEMPLATES_PATH . '/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            http_response_code(404);
            echo "View not found: $view";
        }
        $content = ob_get_clean();
        $layoutFile = TEMPLATES_PATH . '/layout.php';
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }
}