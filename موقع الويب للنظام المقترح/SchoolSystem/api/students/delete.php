<?php
/**
 * API - حذف طالب (AJAX)
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'معرف الطالب مطلوب']);
    exit;
}

try {
    $result = deleteStudent($id);
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'تم حذف الطالب بنجاح']);
    } else {
        echo json_encode(['success' => false, 'message' => 'فشل في الحذف']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'خطأ: ' . $e->getMessage()]);
}
