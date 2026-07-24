<?php
/**
 * API - تحديث معلم
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'طريقة غير صالحة']);
    exit;
}

$id = $_POST['id'] ?? null;
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'المعرف مطلوب']);
    exit;
}

try {
    $sql = "UPDATE teachers SET full_name = ?, national_id = ?, specialization = ?, qualification = ?, 
            phone = ?, email = ?, address = ?, hire_date = ?, salary = ?, updated_at = NOW() WHERE id = ?";
    
    $result = execute($sql, [
        $_POST['full_name'],
        $_POST['national_id'] ?? null,
        $_POST['specialization'] ?? null,
        $_POST['qualification'] ?? null,
        $_POST['phone'] ?? null,
        $_POST['email'] ?? null,
        $_POST['address'] ?? null,
        $_POST['hire_date'] ?? null,
        $_POST['salary'] ?? 0,
        $id
    ]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'تم تحديث بيانات المعلم بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في التحديث']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ: ' . $e->getMessage()]);
}
