<?php
/**
 * Admin API: Toggle Property Status
 */
require_once __DIR__ . '/../../../src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

require_admin();

$input = json_decode(file_get_contents('php://input'), true);
$id = (int)($input['id'] ?? 0);
$status = $input['status'] ?? '';

if (!$id) {
    json_response(['success' => false, 'message' => __('معرف العقار مطلوب')], 400);
}

$allowedStatuses = ['active', 'inactive', 'sold', 'rented'];
if (!in_array($status, $allowedStatuses)) {
    json_response(['success' => false, 'message' => __('حالة غير صالحة')], 400);
}

$propertyModel = new App\Models\Property($GLOBALS['db']);
$property = $propertyModel->findByIdAdmin($id);

if (!$property) {
    json_response(['success' => false, 'message' => __('العقار غير موجود')], 404);
}

$success = $propertyModel->update($id, ['status' => $status]);

if ($success) {
    $statusLabels = [
        'active' => __('نشط'),
        'inactive' => __('غير نشط'),
        'sold' => __('مباع'),
        'rented' => __('مؤجر'),
    ];
    json_response([
        'success' => true,
        'message' => __('تم تحديث حالة العقار إلى') . ': ' . $statusLabels[$status] ?? $status,
        'status' => $status,
        'statusLabel' => $statusLabels[$status] ?? $status,
    ]);
} else {
    json_response(['success' => false, 'message' => __('حدث خطأ أثناء التحديث')], 500);
}