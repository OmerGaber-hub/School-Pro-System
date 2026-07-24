<?php
/**
 * API - تحديث بيانات طالب
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة غير صالحة']);
    exit;
}

$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'معرف الطالب مطلوب']);
    exit;
}

try {
    $result = updateStudent($id, [
        'full_name' => $_POST['full_name'] ?? '',
        'national_id' => $_POST['national_id'] ?? null,
        'birth_date' => $_POST['birth_date'] ?? null,
        'gender' => $_POST['gender'] ?? 'male',
        'class_id' => $_POST['class_id'] ?? null,
        'phone' => $_POST['guardian_phone'] ?? null,
        'address' => $_POST['address'] ?? null,
        'status' => $_POST['status'] ?? 'active'
    ]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث بيانات الطالب بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في التحديث']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ: ' . $e->getMessage()]);
}
