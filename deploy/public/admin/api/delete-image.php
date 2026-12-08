<?php
/**
 * Admin API: Delete Property Image
 */
require_once __DIR__ . '/../../../src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

require_admin();

$input = json_decode(file_get_contents('php://input'), true);
$propertyId = (int)($input['property_id'] ?? 0);
$filename = $input['filename'] ?? '';

if (!$propertyId || !$filename) {
    json_response(['success' => false, 'message' => __('بيانات غير مكتملة')], 400);
}

$propertyModel = new App\Models\Property($GLOBALS['db']);
$success = $propertyModel->deleteImage($propertyId, $filename);

if ($success) {
    json_response(['success' => true, 'message' => __('تم حذف الصورة بنجاح')]);
} else {
    json_response(['success' => false, 'message' => __('حدث خطأ أو الصورة غير موجودة')], 500);
}