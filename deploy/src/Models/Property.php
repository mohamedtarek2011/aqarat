<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Upload;

/**
 * Property model for real estate listings
 */
class Property
{
    private Database $db;
    private string $table = 'properties';
    private Upload $upload;

    public function __construct(Database $db)
    {
        $this->db = $db;
        $this->upload = new Upload();
    }

    /**
     * Get all properties with filters (for public listing)
     */
    public function getAll(array $filters = [], int $limit = 12, int $offset = 0): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active'";
        $params = [];

        // Type filter
        if (!empty($filters['type'])) {
            $sql .= " AND type = :type";
            $params['type'] = $filters['type'];
        }

        // Transaction filter
        if (!empty($filters['transaction'])) {
            $sql .= " AND transaction_type = :transaction";
            $params['transaction'] = $filters['transaction'];
        }

        // City filter
        if (!empty($filters['city'])) {
            $sql .= " AND city = :city";
            $params['city'] = $filters['city'];
        }

        // Price range filter
        if (!empty($filters['min_price'])) {
            $sql .= " AND price >= :min_price";
            $params['min_price'] = (float)$filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND price <= :max_price";
            $params['max_price'] = (float)$filters['max_price'];
        }

        // Bedrooms filter
        if (!empty($filters['bedrooms'])) {
            $sql .= " AND bedrooms >= :bedrooms";
            $params['bedrooms'] = (int)$filters['bedrooms'];
        }

        // Bathrooms filter
        if (!empty($filters['bathrooms'])) {
            $sql .= " AND bathrooms >= :bathrooms";
            $params['bathrooms'] = (int)$filters['bathrooms'];
        }

        // Area filter
        if (!empty($filters['min_area'])) {
            $sql .= " AND area >= :min_area";
            $params['min_area'] = (float)$filters['min_area'];
        }
        if (!empty($filters['max_area'])) {
            $sql .= " AND area <= :max_area";
            $params['max_area'] = (float)$filters['max_area'];
        }

        // Featured filter
        if (!empty($filters['featured'])) {
            $sql .= " AND featured = 1";
        }

        // Search query
        if (!empty($filters['search'])) {
            $sql .= " AND (title LIKE :search OR description LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        // Order
        $orderBy = $filters['order_by'] ?? 'created_at';
        $orderDir = $filters['order_dir'] ?? 'DESC';
        $allowedOrders = ['created_at', 'price', 'area', 'title'];
        $allowedDirs = ['ASC', 'DESC'];
        if (in_array($orderBy, $allowedOrders) && in_array(strtoupper($orderDir), $allowedDirs)) {
            $sql .= " ORDER BY {$orderBy} " . strtoupper($orderDir);
        } else {
            $sql .= " ORDER BY created_at DESC";
        }

        // Pagination
        $sql .= " LIMIT :limit OFFSET :offset";
        $params['limit'] = $limit;
        $params['offset'] = $offset;

        $properties = $this->db->fetchAll($sql, $params);

        // Parse images JSON for each property
        foreach ($properties as &$property) {
            $property['images'] = json_decode($property['images_json'] ?? '[]', true) ?: [];
            $property['main_image'] = $property['images'][0] ?? null;
        }

        return $properties;
    }

    /**
     * Count properties with filters (for pagination)
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE status = 'active'";
        $params = [];

        if (!empty($filters['type'])) {
            $sql .= " AND type = :type";
            $params['type'] = $filters['type'];
        }
        if (!empty($filters['transaction'])) {
            $sql .= " AND transaction_type = :transaction";
            $params['transaction'] = $filters['transaction'];
        }
        if (!empty($filters['city'])) {
            $sql .= " AND city = :city";
            $params['city'] = $filters['city'];
        }
        if (!empty($filters['min_price'])) {
            $sql .= " AND price >= :min_price";
            $params['min_price'] = (float)$filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $sql .= " AND price <= :max_price";
            $params['max_price'] = (float)$filters['max_price'];
        }
        if (!empty($filters['bedrooms'])) {
            $sql .= " AND bedrooms >= :bedrooms";
            $params['bedrooms'] = (int)$filters['bedrooms'];
        }
        if (!empty($filters['bathrooms'])) {
            $sql .= " AND bathrooms >= :bathrooms";
            $params['bathrooms'] = (int)$filters['bathrooms'];
        }
        if (!empty($filters['min_area'])) {
            $sql .= " AND area >= :min_area";
            $params['min_area'] = (float)$filters['min_area'];
        }
        if (!empty($filters['max_area'])) {
            $sql .= " AND area <= :max_area";
            $params['max_area'] = (float)$filters['max_area'];
        }
        if (!empty($filters['featured'])) {
            $sql .= " AND featured = 1";
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (title LIKE :search OR description LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        return (int)$this->db->fetchColumn($sql, $params);
    }

    /**
     * Get property by slug (for clean URLs)
     */
    public function findBySlug(string $slug): ?array
    {
        $property = $this->db->fetch("SELECT * FROM {$this->table} WHERE slug = :slug", ['slug' => $slug]);

        if (!$property) {
            return null;
        }

        $property['images'] = json_decode($property['images_json'] ?? '[]', true) ?: [];
        $property['main_image'] = $property['images'][0] ?? null;

        return $property;
    }

    /**
     * Get property by ID (for public detail page)
     */
    public function findById(int $id): ?array
    {
        $property = $this->db->fetch("SELECT * FROM {$this->table} WHERE id = :id AND status = 'active'", ['id' => $id]);

        if (!$property) {
            return null;
        }

        $property['images'] = json_decode($property['images_json'] ?? '[]', true) ?: [];
        $property['main_image'] = $property['images'][0] ?? null;

        return $property;
    }

    /**
     * Get property by ID (for admin - includes inactive)
     */
    public function findByIdAdmin(int $id): ?array
    {
        $property = $this->db->fetch("SELECT * FROM {$this->table} WHERE id = :id", ['id' => $id]);

        if (!$property) {
            return null;
        }

        $property['images'] = json_decode($property['images_json'] ?? '[]', true) ?: [];
        $property['main_image'] = $property['images'][0] ?? null;

        return $property;
    }

    /**
     * Get featured properties (for homepage)
     */
    public function getFeatured(int $limit = 6): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' AND featured = 1 ORDER BY created_at DESC LIMIT :limit";
        $properties = $this->db->fetchAll($sql, ['limit' => $limit]);

        foreach ($properties as &$property) {
            $property['images'] = json_decode($property['images_json'] ?? '[]', true) ?: [];
            $property['main_image'] = $property['images'][0] ?? null;
        }

        return $properties;
    }

    /**
     * Get latest properties (for homepage)
     */
    public function getLatest(int $limit = 6): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY created_at DESC LIMIT :limit";
        $properties = $this->db->fetchAll($sql, ['limit' => $limit]);

        foreach ($properties as &$property) {
            $property['images'] = json_decode($property['images_json'] ?? '[]', true) ?: [];
            $property['main_image'] = $property['images'][0] ?? null;
        }

        return $properties;
    }

    /**
     * Create a new property
     */
    public function create(array $data, array $images = []): int
    {
        $imagesJson = json_encode($images, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        // Generate slug from title
        $slug = generate_slug($data['title'], 0); // Will be updated after insert with ID

        $propertyData = [
            'type' => $data['type'],
            'transaction_type' => $data['transaction_type'],
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'] ?? '',
            'price' => (float)$data['price'],
            'currency' => $data['currency'] ?? 'EGP',
            'city' => $data['city'],
            'bedrooms' => (int)($data['bedrooms'] ?? 0),
            'bathrooms' => (int)($data['bathrooms'] ?? 0),
            'area' => (float)($data['area'] ?? 0),
            'floor' => $data['floor'] ?? null,
            'finishing' => $data['finishing'] ?? null,
            'images_json' => $imagesJson,
            'featured' => isset($data['featured']) ? 1 : 0,
            'status' => $data['status'] ?? 'active',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $id = $this->db->insert($this->table, $propertyData);

        // Update slug with actual ID
        $slug = generate_slug($data['title'], $id);
        $this->db->update($this->table, ['slug' => $slug], 'id = :id', ['id' => $id]);

        return $id;
    }

    /**
     * Update a property
     */
    public function update(int $id, array $data, array $images = []): bool
    {
        $imagesJson = json_encode($images, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $propertyData = [
            'type' => $data['type'],
            'transaction_type' => $data['transaction_type'],
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'price' => (float)$data['price'],
            'currency' => $data['currency'] ?? 'EGP',
            'city' => $data['city'],
            'bedrooms' => (int)($data['bedrooms'] ?? 0),
            'bathrooms' => (int)($data['bathrooms'] ?? 0),
            'area' => (float)($data['area'] ?? 0),
            'floor' => $data['floor'] ?? null,
            'finishing' => $data['finishing'] ?? null,
            'images_json' => $imagesJson,
            'featured' => isset($data['featured']) ? 1 : 0,
            'status' => $data['status'] ?? 'active',
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Update slug if title changed
        $currentProperty = $this->findByIdAdmin($id);
        if ($currentProperty && $currentProperty['title'] !== $data['title']) {
            $propertyData['slug'] = generate_slug($data['title'], $id);
        }

        return $this->db->update($this->table, $propertyData, 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Delete a property and its images
     */
    public function delete(int $id): bool
    {
        $property = $this->findByIdAdmin($id);
        if ($property && !empty($property['images'])) {
            foreach ($property['images'] as $image) {
                $this->upload->delete($image);
            }
        }

        return $this->db->delete($this->table, 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(int $id): bool
    {
        $property = $this->findByIdAdmin($id);
        if (!$property) {
            return false;
        }

        $newFeatured = $property['featured'] ? 0 : 1;
        return $this->db->update($this->table, ['featured' => $newFeatured, 'updated_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Toggle status (active/inactive)
     */
    public function toggleStatus(int $id): bool
    {
        $property = $this->findByIdAdmin($id);
        if (!$property) {
            return false;
        }

        $newStatus = $property['status'] === 'active' ? 'inactive' : 'active';
        return $this->db->update($this->table, ['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]) > 0;
    }

    /**
     * Upload property images
     */
    public function uploadImages(array $files): array
    {
        $uploaded = [];
        $errors = [];

        foreach ($files as $file) {
            // Create a temporary single file upload
            $_FILES['temp_image'] = $file;
            $result = $this->upload->upload('temp_image', 'property');
            unset($_FILES['temp_image']);

            if ($result['success']) {
                $uploaded[] = $result['filename'];
            } else {
                $errors[] = $result['error'];
            }
        }

        return ['uploaded' => $uploaded, 'errors' => $errors];
    }

    /**
     * Delete a single image from property
     */
    public function deleteImage(int $propertyId, string $filename): bool
    {
        $property = $this->findByIdAdmin($propertyId);
        if (!$property) {
            return false;
        }

        $images = $property['images'];
        $key = array_search($filename, $images, true);

        if ($key === false) {
            return false;
        }

        // Delete file from disk
        $this->upload->delete($filename);

        // Remove from array
        unset($images[$key]);
        $images = array_values($images); // Re-index

        // Update database
        $imagesJson = json_encode($images, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return $this->db->update($this->table, ['images_json' => $imagesJson, 'updated_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $propertyId]) > 0;
    }

    /**
     * Reorder images
     */
    public function reorderImages(int $propertyId, array $orderedFilenames): bool
    {
        $property = $this->findByIdAdmin($propertyId);
        if (!$property) {
            return false;
        }

        // Validate that all filenames belong to this property
        $currentImages = $property['images'];
        foreach ($orderedFilenames as $filename) {
            if (!in_array($filename, $currentImages, true)) {
                return false;
            }
        }

        $imagesJson = json_encode($orderedFilenames, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return $this->db->update($this->table, ['images_json' => $imagesJson, 'updated_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $propertyId]) > 0;
    }

    /**
     * Get distinct property types
     */
    public function getTypes(): array
    {
        return $this->db->fetchAll("SELECT DISTINCT type FROM {$this->table} WHERE status = 'active' ORDER BY type");
    }

    /**
     * Get distinct cities
     */
    public function getCities(): array
    {
        return $this->db->fetchAll("SELECT DISTINCT city FROM {$this->table} WHERE status = 'active' ORDER BY city");
    }

    /**
     * Get distinct transaction types
     */
    public function getTransactionTypes(): array
    {
        return $this->db->fetchAll("SELECT DISTINCT transaction_type FROM {$this->table} WHERE status = 'active' ORDER BY transaction_type");
    }

    /**
     * Get price range
     */
    public function getPriceRange(): array
    {
        $result = $this->db->fetch("SELECT MIN(price) as min_price, MAX(price) as max_price FROM {$this->table} WHERE status = 'active'");
        return [
            'min' => (float)($result['min_price'] ?? 0),
            'max' => (float)($result['max_price'] ?? 0),
        ];
    }

    /**
     * Get area range
     */
    public function getAreaRange(): array
    {
        $result = $this->db->fetch("SELECT MIN(area) as min_area, MAX(area) as max_area FROM {$this->table} WHERE status = 'active'");
        return [
            'min' => (float)($result['min_area'] ?? 0),
            'max' => (float)($result['max_area'] ?? 0),
        ];
    }

    /**
     * Get max bedrooms
     */
    public function getMaxBedrooms(): int
    {
        $result = $this->db->fetch("SELECT MAX(bedrooms) as max_bedrooms FROM {$this->table} WHERE status = 'active'");
        return (int)($result['max_bedrooms'] ?? 0);
    }

    /**
     * Get max bathrooms
     */
    public function getMaxBathrooms(): int
    {
        $result = $this->db->fetch("SELECT MAX(bathrooms) as max_bathrooms FROM {$this->table} WHERE status = 'active'");
        return (int)($result['max_bathrooms'] ?? 0);
    }
}