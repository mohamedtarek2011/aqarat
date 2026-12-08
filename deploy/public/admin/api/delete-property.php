<?php
/**
 * Admin API: Delete Property
 */
require_once __DIR__ . '/../../../src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

require_admin();

$input = json_decode(file_get_contents('php://input'), true);
$id = (int)($input['id'] ?? 0);

if (!$id) {
    json_response(['success' => false, 'message' => __('معرف العقار مطلوب')], 400);
}

$propertyModel = new App\Models\Property($GLOBALS['db']);
$success = $propertyModel->delete($id);

if ($success) {
    json_response(['success' => true, 'message' => __('تم حذف العقار بنجاح')]);
} else {
    json_response(['success' => false, 'message' => __('حدث خطأ أثناء الحذف')], 500);
}