<?php
/**
 * Admin API: Toggle Featured Property
 */
require_once __DIR__ . '/../../../src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

require_admin();

$input = json_decode(file_get_contents('php://input'), true);
$id = (int)($input['id'] ?? 0);
$featured = (int)($input['featured'] ?? 0);

if (!$id) {
    json_response(['success' => false, 'message' => __('معرف العقار مطلوب')], 400);
}

$controller = new App\Controllers\AdminController($GLOBALS['db']);
// Call the model directly for API
$propertyModel = new App\Models\Property($GLOBALS['db']);
$success = $propertyModel->toggleFeatured($id);

if ($success) {
    $property = $propertyModel->findByIdAdmin($id);
    json_response([
        'success' => true,
        'message' => $property['featured'] ? __('تم تفعيل العقار المميز') : __('تم إلغاء تفعيل العقار المميز'),
        'featured' => $property['featured'],
    ]);
} else {
    json_response(['success' => false, 'message' => __('حدث خطأ')], 500);
}